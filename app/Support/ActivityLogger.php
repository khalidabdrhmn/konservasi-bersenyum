<?php

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * T2.6 — Pencatat aktivitas penting dengan sanitasi properti.
 *
 * Properti yang mengandung kata kunci rahasia (password/token/secret) dibuang
 * sebelum disimpan (TDD 4.4: whitelist properti, never log secrets).
 */
class ActivityLogger
{
    public static function log(
        string $event,
        ?Model $subject = null,
        array $properties = [],
        ?Request $request = null
    ): void {
        $request = $request ?? request();

        $safe = self::sanitize($properties);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'event' => $event,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'description' => $safe['description'] ?? null,
            'properties' => $safe === [] ? null : $safe,
            'ip_address' => $request?->ip(),
        ]);
    }

    /**
     * Buang properti yang mengandung kata kunci rahasia. Dipisah agar dapat
     * diuji tanpa menyentuh database.
     */
    public static function sanitize(array $properties): array
    {
        return array_filter(
            $properties,
            fn ($key) => ! preg_match('/pass|token|secret|credential/i', (string) $key),
            ARRAY_FILTER_USE_KEY
        );
    }
}