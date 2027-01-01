<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login', [
            'googleEnabled' => $this->isGoogleConfigured(),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $this->claimGuestResumes($request, Auth::user());

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Selamat datang kembali, '.Auth::user()->name.'!');
        }

        return back()
            ->withErrors(['email' => 'Email atau kata sandi tidak cocok.'])
            ->onlyInput('email');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register', [
            'googleEnabled' => $this->isGoogleConfigured(),
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $this->claimGuestResumes($request, $user);

        return redirect()->route('dashboard')
            ->with('success', 'Akun berhasil dibuat! Semua CV kamu sekarang tersimpan aman.');
    }

    public function redirectToGoogle(Request $request): RedirectResponse
    {
        if (! $this->isGoogleConfigured()) {
            return redirect()->route('login')
                ->withErrors(['google' => 'Login Google belum diaktifkan di server. Sementara masuk pakai email atau Akun Demo dulu ya.']);
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);

        $redirectUri = $this->googleRedirectUri($request);
        $request->session()->put('google_oauth_redirect', $redirectUri);

        $query = http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        if (! $this->isGoogleConfigured()) {
            return redirect()->route('login')
                ->withErrors(['google' => 'Login Google belum dikonfigurasi di server.']);
        }

        if ($request->filled('error')) {
            return redirect()->route('login')
                ->withErrors(['google' => 'Login Google dibatalkan. Silakan coba lagi.']);
        }

        $expectedState = (string) $request->session()->pull('google_oauth_state', '');
        $receivedState = (string) $request->query('state', '');
        if ($expectedState === '' || ! hash_equals($expectedState, $receivedState)) {
            return redirect()->route('login')
                ->withErrors(['google' => 'Sesi login Google kedaluwarsa. Silakan ulangi.']);
        }

        $code = (string) $request->query('code', '');
        if ($code === '') {
            return redirect()->route('login')
                ->withErrors(['google' => 'Kode verifikasi Google tidak ditemukan.']);
        }

        $redirectUri = (string) $request->session()->pull('google_oauth_redirect', $this->googleRedirectUri($request));

        try {
            $tokenRes = Http::asForm()->timeout(15)->post('https://oauth2.googleapis.com/token', [
                'code' => $code,
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => $redirectUri,
                'grant_type' => 'authorization_code',
            ]);

            if (! $tokenRes->successful()) {
                return redirect()->route('login')
                    ->withErrors(['google' => 'Gagal memverifikasi akun Google. Coba lagi sebentar.']);
            }

            $accessToken = (string) $tokenRes->json('access_token', '');
            $profileRes = Http::withToken($accessToken)->timeout(15)
                ->get('https://www.googleapis.com/oauth2/v3/userinfo');

            if (! $profileRes->successful()) {
                return redirect()->route('login')
                    ->withErrors(['google' => 'Gagal mengambil profil akun Google.']);
            }

            $email = strtolower(trim((string) $profileRes->json('email', '')));
            $name = trim((string) $profileRes->json('name', '')) ?: Str::before($email, '@');

            if ($email === '') {
                return redirect()->route('login')
                    ->withErrors(['google' => 'Email akun Google tidak tersedia.']);
            }
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->withErrors(['google' => 'Koneksi ke Google sedang terganggu. Silakan coba lagi.']);
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => Str::limit($name, 100, ''),
                'password' => Hash::make(Str::random(32)),
            ]
        );

        if (! $user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();
        $this->claimGuestResumes($request, $user);

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Berhasil masuk dengan Google. Halo, '.$user->name.'!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Kamu berhasil keluar.');
    }

    private function isGoogleConfigured(): bool
    {
        return trim((string) config('services.google.client_id', '')) !== ''
            && trim((string) config('services.google.client_secret', '')) !== '';
    }

    private function googleRedirectUri(Request $request): string
    {
        $configured = trim((string) config('services.google.redirect', ''));
        if ($configured !== '') {
            return $configured;
        }

        return $request->getSchemeAndHttpHost().'/auth/google/callback';
    }

    private function claimGuestResumes(Request $request, User $user): void
    {
        $guestToken = $request->cookie('cvkita_guest_token');
        if (! $guestToken) {
            return;
        }

        Resume::whereNull('user_id')
            ->where('guest_token', $guestToken)
            ->update([
                'user_id' => $user->id,
                'guest_token' => null,
            ]);
    }
}
