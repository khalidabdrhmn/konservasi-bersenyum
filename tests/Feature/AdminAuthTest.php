<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

/**
 * T6.2 — Smoke test otorisasi (read-only, tanpa RefreshDatabase).
 * Memverifikasi area admin dilindungi middleware auth + permission.
 */
class AdminAuthTest extends TestCase
{
    public function test_guest_is_redirected_from_admin(): void
    {
        $this->get('/admin/dashboard')
            ->assertRedirect(route('login'));
    }

    public function test_login_page_is_public(): void
    {
        $this->get('/admin/login')->assertOk();
    }

    public function test_super_admin_can_access_dashboard(): void
    {
        $user = User::with('roles')->first();

        if (! $user) {
            $this->markTestSkipped('Tidak ada user di DB.');
        }

        $this->actingAs($user)
            ->get('/admin/dashboard/statistics')
            ->assertOk();
    }
}