<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * T1.3 — Normalisasi idempoten `members` → `positions` + `member_assignments`.
 *
 * Untuk setiap anggota dengan string `position` legacy:
 *  - find-or-create `positions` (name = position, per periode + divisi),
 *  - find-or-create `member_assignments` (member_id, position_id, is_primary).
 *
 * Juga mengisi `full_name` dari `name` bila masih NULL. Idempoten: memakai
 * unique(management_period_id, slug) pada positions dan unique(member_id,
 * position_id) pada member_assignments. Tidak menghapus kolom legacy.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('members', 'position') || ! Schema::hasTable('member_assignments')) {
            return;
        }

        $members = DB::table('members')
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->get(['id', 'management_period_id', 'division_id', 'name', 'full_name', 'position', 'start_date', 'end_date']);

        foreach ($members as $member) {
            if (empty($member->full_name) && ! empty($member->name)) {
                DB::table('members')->where('id', $member->id)->update(['full_name' => $member->name]);
            }

            $positionName = trim((string) $member->position);
            if ($positionName === '' || empty($member->management_period_id)) {
                continue;
            }

            $positionId = $this->resolvePosition($member, $positionName);
            if (! $positionId) {
                continue;
            }

            $exists = DB::table('member_assignments')
                ->where('member_id', $member->id)
                ->where('position_id', $positionId)
                ->exists();

            if (! $exists) {
                DB::table('member_assignments')->insert([
                    'member_id' => $member->id,
                    'position_id' => $positionId,
                    'start_date' => $member->start_date,
                    'end_date' => $member->end_date,
                    'is_primary' => true,
                    'sort_order' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Backfill tidak direversikan (kehilangan data). Biarkan hasil normalisasi.
    }

    private function resolvePosition(object $member, string $name): ?int
    {
        $periodId = $member->management_period_id;
        $divisionId = $member->division_id;

        $existing = DB::table('positions')
            ->where('management_period_id', $periodId)
            ->where('name', $name)
            ->when($divisionId, fn ($q) => $q->where('division_id', $divisionId))
            ->first(['id']);

        if ($existing) {
            return (int) $existing->id;
        }

        $base = Str::slug($name) ?: 'jabatan';
        $slug = $base;
        $counter = 2;
        while (DB::table('positions')->where('management_period_id', $periodId)->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        $id = DB::table('positions')->insertGetId([
            'management_period_id' => $periodId,
            'division_id' => $divisionId,
            'name' => $name,
            'slug' => $slug,
            'sort_order' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return (int) $id;
    }
};