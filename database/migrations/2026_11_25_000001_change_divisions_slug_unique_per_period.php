<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * T1.2 — Ubah keunikan slug divisions dari global menjadi unik per periode.
 *
 * TDD 4.1: slug divisi unik dalam satu periode. Migration ini men-drop unique
 * global `divisions_slug_unique` dan menggantinya dengan unique komposit
 * (management_period_id, slug). Baris legacy dengan management_period_id NULL
 * tetap diizinkan (MySQL memperlakukan NULL sebagai distinct) sehingga aman
 * untuk data lama yang belum dipetakan ke periode.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('divisions', function (Blueprint $table) {
            if (Schema::hasColumn('divisions', 'management_period_id')) {
                $table->dropUnique(['slug']);
                $table->unique(['management_period_id', 'slug']);
            }
        });
    }

    public function down(): void
    {
        Schema::table('divisions', function (Blueprint $table) {
            if (Schema::hasColumn('divisions', 'management_period_id')) {
                $table->dropUnique(['management_period_id', 'slug']);
                $table->unique(['slug']);
            }
        });
    }
};