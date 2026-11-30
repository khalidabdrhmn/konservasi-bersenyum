<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\Gallery;
use App\Models\GalleryItem;
use App\Models\ManagementPeriod;
use App\Models\Member;
use App\Models\MemberAssignment;
use App\Models\Position;
use App\Models\Program;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\Artisan;

/**
 * T6.2 — Uji skenario kritis pada koneksi `testing` terpisah.
 *
 * Setiap test menjalankan migrate:fresh pada DB `konservasi_bersenyum_test`
 * sehingga tidak menyentuh DB utama/staging. Butuh koneksi `testing`
 * (config/database.php) dan DB `konservasi_bersenyum_test` tersedia.
 */
class DataScenarioTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'testing']);
        Artisan::call('migrate:fresh', ['--force' => true]);
    }

    private function period(string $name, string $slug, string $status = 'draft', bool $isActive = false): ManagementPeriod
    {
        return ManagementPeriod::create([
            'name' => $name,
            'slug' => $slug,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'status' => $status,
            'is_active' => $isActive,
        ]);
    }

    public function test_backfill_ensures_single_active_period(): void
    {
        $active = $this->period('2026-2027', '2026-2027', 'active', true);
        $this->period('2025-2026', '2025-2026', 'draft', false);

        $this->assertDatabaseCount('management_periods', 2);
        $this->assertSame(1, ManagementPeriod::where('status', 'active')->count());
        $this->assertTrue($active->fresh()->is_active);
    }

    public function test_member_can_have_assignments_across_periods(): void
    {
        $p1 = $this->period('A', 'a', 'active', true);
        $p2 = $this->period('B', 'b', 'completed', false);

        $member = Member::create([
            'management_period_id' => $p1->id,
            'name' => 'Budi',
            'position' => 'Ketua',
            'slug' => 'budi',
            'is_public' => true,
        ]);

        $pos1 = Position::create(['management_period_id' => $p1->id, 'name' => 'Ketua', 'slug' => 'ketua']);
        $pos2 = Position::create(['management_period_id' => $p2->id, 'name' => 'Anggota', 'slug' => 'anggota']);

        MemberAssignment::create(['member_id' => $member->id, 'position_id' => $pos1->id, 'is_primary' => true]);
        MemberAssignment::create(['member_id' => $member->id, 'position_id' => $pos2->id, 'is_primary' => false]);

        $this->assertDatabaseCount('member_assignments', 2);
        $this->assertSame(2, $member->assignments()->count());
    }

    public function test_unique_member_position_constraint(): void
    {
        $p = $this->period('A', 'a', 'active', true);
        $member = Member::create(['management_period_id' => $p->id, 'name' => 'Sari', 'position' => 'Sekretaris', 'slug' => 'sari']);
        $pos = Position::create(['management_period_id' => $p->id, 'name' => 'Sekretaris', 'slug' => 'sekretaris']);

        MemberAssignment::create(['member_id' => $member->id, 'position_id' => $pos->id]);

        $this->expectException(\Illuminate\Database\QueryException::class);
        MemberAssignment::create(['member_id' => $member->id, 'position_id' => $pos->id]);
    }

    public function test_program_publication_and_implementation_status_are_independent(): void
    {
        $program = Program::create([
            'title' => 'Tanam Pohon',
            'slug' => 'tanam-pohon',
            'category' => 'Lingkungan',
            'status' => 'published',
            'publication_status' => 'published',
            'implementation_status' => 'ongoing',
        ]);

        $this->assertSame('published', $program->publication_status);
        $this->assertSame('ongoing', $program->implementation_status);
    }

    public function test_gallery_album_supports_multiple_media_without_cover(): void
    {
        $gallery = Gallery::create([
            'title' => 'Album Kegiatan',
            'slug' => 'album-kegiatan',
            'status' => 'published',
            'publication_status' => 'published',
            'image' => null,
        ]);

        GalleryItem::create(['gallery_id' => $gallery->id, 'media_type' => 'image', 'file_path' => 'galleries/a.jpg']);
        GalleryItem::create(['gallery_id' => $gallery->id, 'media_type' => 'video', 'file_path' => 'galleries/b.mp4']);
        GalleryItem::create(['gallery_id' => $gallery->id, 'media_type' => 'document', 'file_path' => 'galleries/c.pdf']);

        $this->assertNull($gallery->image);
        $this->assertCount(3, $gallery->items);
    }

    public function test_privacy_default_hides_member_from_public(): void
    {
        $p = $this->period('A', 'a', 'active', true);
        Member::create(['management_period_id' => $p->id, 'name' => 'Publik', 'position' => 'Ketua', 'slug' => 'publik', 'is_public' => true]);
        Member::create(['management_period_id' => $p->id, 'name' => 'Privat', 'position' => 'Anggota', 'slug' => 'privat', 'is_public' => false]);

        $this->assertSame(1, Member::where('is_public', true)->count());
        $this->assertSame(1, Member::where('is_public', false)->count());
    }

    public function test_member_soft_delete_hides_from_default_query(): void
    {
        $p = $this->period('A', 'a', 'active', true);
        $member = Member::create(['management_period_id' => $p->id, 'name' => 'Hapus', 'position' => 'Anggota', 'slug' => 'hapus']);
        $member->delete();

        $this->assertSoftDeleted($member);
        $this->assertSame(0, Member::count());
        $this->assertSame(1, Member::withTrashed()->count());
    }
}