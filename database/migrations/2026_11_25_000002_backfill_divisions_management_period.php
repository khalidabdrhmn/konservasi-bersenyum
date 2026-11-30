<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * T1.2 — Backfill idempoten `divisions.management_period_id`.
 *
 * Mengisi periode untuk divisi legacy yang masih NULL. Prioritas:
 * 1) periode aktif (status='active' atau is_active=1),
 * 2) fallback periode terbaru (order by id desc).
 *
 * Hanya menyentuh baris dengan management_period_id NULL sehingga aman
 * dijalankan ulang. Tidak ada drop kolom legacy (additive-first).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('divisions', 'management_period_id')) {
            return;
        }

        $period = DB::table('management_periods')
            ->where('status', 'active')
            ->orWhere('is_active', true)
            ->orderByDesc('id')
            ->first(['id']);

        if (! $period) {
            $period = DB::table('management_periods')->orderByDesc('id')->first(['id']);
        }

        if (! $period) {
            return;
        }

        DB::table('divisions')
            ->whereNull('management_period_id')
            ->update(['management_period_id' => $period->id]);
    }

    public function down(): void
    {
        // Backfill tidak direversikan (kehilangan data). Biarkan nilai hasil backfill.
    }
};