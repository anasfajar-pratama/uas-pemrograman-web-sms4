<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    public static function get(string $key, ?string $default = null): ?string
    {
        return static::where('key', $key)->value('value') ?? $default;
    }

    public static function set(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function kelasRaw(): string
    {
        return (string) static::get('kelas', 'ase11;ase12');
    }

    public static function kelasList(): array
    {
        return collect(explode(';', static::kelasRaw()))
            ->map(fn ($kelas) => trim($kelas))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
