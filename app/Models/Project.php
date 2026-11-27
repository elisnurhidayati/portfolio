<?php

namespace App\Models;

class Project extends ConfigModel
{
    protected static string $configKey = 'projects';

    public function getRouteKeyName()
    {
        return 'slug';
    }

    /** Proyek berikutnya; kembali ke yang pertama jika sudah di akhir. */
    public function next(): ?static
    {
        $all = static::all();
        $i = $all->search(fn ($p) => $p->id === $this->id);

        return $all->get($i + 1) ?? $all->first();
    }

    /**
     * Judul bagian "highlights" di halaman detail, mengikuti jenis proyek (`kind`):
     * skripsi → hasil, magang → kontribusi, lainnya → fitur.
     *
     * @return array{label: string, lead: string, accent: string}
     */
    public function highlightsHeading(): array
    {
        $kind = strtolower($this->kind);

        return match (true) {
            str_contains($kind, 'thesis') || str_contains($kind, 'skripsi')
                => ['label' => 'Results', 'lead' => 'Key', 'accent' => 'Results'],
            str_contains($kind, 'internship') || str_contains($kind, 'magang')
                => ['label' => 'Contributions', 'lead' => 'My', 'accent' => 'Contributions'],
            default
                => ['label' => 'Features', 'lead' => 'Key', 'accent' => 'Features'],
        };
    }
}