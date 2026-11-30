<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * T1.5 — Jadikan `galleries.image` nullable.
 *
 * Album target dapat memiliki cover legacy (image) atau sepenuhnya memakai
 * `gallery_items`. Membuat kolom nullable bersifat additive (melonggarkan
 * constraint), tidak menghapus data. Idempoten.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('galleries', 'image')) {
            return;
        }

        Schema::table('galleries', function (Blueprint $table) {
            $table->string('image')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Tidak mengembalikan NOT NULL: album tanpa cover akan gagal disimpan.
        // Biarkan nullable (additive, aman).
    }
};