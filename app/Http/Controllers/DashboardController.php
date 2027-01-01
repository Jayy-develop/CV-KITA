<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $resumes = $request->user()
            ->resumes()
            ->when($search !== '', fn ($q) => $q->where('title', 'like', '%'.$search.'%'))
            ->latest('updated_at')
            ->get();

        $templates = Template::active()->get()->keyBy('slug');

        return view('pages.dashboard', [
            'resumes' => $resumes,
            'templates' => $templates,
            'search' => $search,
        ]);
    }
}
