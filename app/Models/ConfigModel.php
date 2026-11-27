<?php

namespace App\Models;

use Illuminate\Contracts\Routing\UrlRoutable;
use Illuminate\Support\Collection;

/**
 * Pengganti model Eloquent yang membaca data dari config/portfolio_data.php
 * (tanpa database). Properti diakses seperti model biasa: $project->title.
 */
abstract class ConfigModel implements UrlRoutable
{
    /** Key di config('portfolio.<key>'). */
    protected static string $configKey;

    public function __construct(protected array $attributes = [])
    {
    }

    public function __get(string $name): mixed
    {
        return $this->attributes[$name] ?? null;
    }

    public function __isset(string $name): bool
    {
        return isset($this->attributes[$name]);
    }

    /** Semua data, berurutan seperti kolom `position` di database. */
    public static function all(): Collection
    {
        return collect(config('portfolio.'.static::$configKey, []))
            ->values()
            ->map(fn (array $row, int $i) => new static($row + ['position' => $i + 1]));
    }

    public static function count(): int
    {
        return static::all()->count();
    }

    public function isNot(?self $other): bool
    {
        return ! $other || $other::class !== static::class || $other->id !== $this->id;
    }

    // --- UrlRoutable: membuat route('projects.show', $project) dan binding {project} tetap jalan ---

    public function getRouteKeyName()
    {
        return 'id';
    }

    public function getRouteKey()
    {
        return $this->{$this->getRouteKeyName()};
    }

    public function resolveRouteBinding($value, $field = null)
    {
        $field ??= $this->getRouteKeyName();

        return static::all()->first(fn ($m) => (string) $m->{$field} === (string) $value);
    }

    public function resolveChildRouteBinding($childType, $value, $field)
    {
        return null;
    }
}