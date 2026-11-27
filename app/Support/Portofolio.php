<?php

namespace App\Support;

use Illuminate\Support\Collection;

class Portofolio
{
    public static function profile(): array   { return config('portofolio.profile'); }
    public static function skills(): Collection   { return collect(config('portofolio.skills')); }
    public static function resume(): array    { return config('portofolio.resume'); }
    public static function stats(): Collection    { return collect(config('portofolio.stats')); }
    public static function certificates(): Collection
    {
        // Sertifikat bertanda draft tidak ditampilkan di situs publik
        return collect(config('portofolio.certificates'))->reject(fn ($c) => $c['draft'] ?? false)->values();
    }
    public static function projects(): Collection { return collect(config('portofolio.projects')); }

    public static function project(string $slug): ?array
    {
        return static::projects()->firstWhere('slug', $slug);
    }
}