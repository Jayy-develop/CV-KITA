<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Resume extends Model
{
    protected $fillable = [
        'uuid',
        'user_id',
        'guest_token',
        'title',
        'slug',
        'template_slug',
        'language',
        'theme_config',
        'section_order',
        'content',
        'is_public',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'theme_config' => 'array',
            'section_order' => 'array',
            'content' => 'array',
            'is_public' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Resume $resume) {
            if (empty($resume->uuid)) {
                $resume->uuid = (string) Str::uuid();
            }
            if (empty($resume->slug)) {
                $resume->slug = self::generateUniqueSlug($resume->title ?: 'cv-saya');
            }
        });
    }

    public static function generateUniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slugBase = Str::slug($base) ?: 'cv-saya';
        $slug = $slugBase;
        $counter = 1;

        while (
            self::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $slugBase.'-'.Str::lower(Str::random(4));
            $counter++;
            if ($counter > 10) {
                $slug = $slugBase.'-'.time();
                break;
            }
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isOwnedBy(?User $user, ?string $guestToken): bool
    {
        if ($user && $this->user_id === $user->id) {
            return true;
        }

        if ($guestToken && $this->guest_token && hash_equals($this->guest_token, $guestToken)) {
            return true;
        }

        return false;
    }
}
