<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * T1.1 — Backfill idempoten kolom target pada management_periods.
 *
 * Mengisi `status` (draft/active/completed/archived) dari `is_active` legacy
 * dan `slug` dari `name` bila masih null. Hanya menyentuh baris yang kolomnya
 * null sehingga aman dijalankan ulang. Kolom legacy `is_active` sengaja
 * dipertahankan (additive-first) dan baru boleh di-drop pada rilis berikutnya
 * setelah seluruh kode berhenti memakainya.
 */
return new class extends Migration
{
    public function up(): void
    {
        $periods = DB::table('management_periods')
            ->orderBy('id')
            ->get(['id', 'name', 'slug', 'is_active', 'status']);

        $usedSlugs = [];

        foreach ($periods as $period) {
            $update = [];

            if (empty($period->slug)) {
                $base = Str::slug($period->name) ?: 'periode-'.$period->id;
                $slug = $base;
                $counter = 2;
                while (isset($usedSlugs[$slug]) || DB::table('management_periods')
                    ->where('id', '!=', $period->id)
                    ->where('slug', $slug)
                    ->exists()) {
                    $slug = $base.'-'.$counter++;
                }
                $usedSlugs[$slug] = true;
                $update['slug'] = $slug;
            }

            if (empty($period->status)) {
                $update['status'] = $period->is_active ? 'active' : 'draft';
            }

            if (! empty($update)) {
                DB::table('management_periods')->where('id', $period->id)->update($update);
            }
        }
    }

    public function down(): void
    {
        // Backfill tidak dapat direversikan secara aman tanpa kehilangan data.
        // Biarkan nilai hasil backfill; rollback skema ditangani migration target.
    }
};