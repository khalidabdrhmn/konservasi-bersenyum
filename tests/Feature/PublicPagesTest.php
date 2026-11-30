<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * T6.1 — Smoke test halaman publik (read-only, tanpa RefreshDatabase agar
 * tidak menyentuh/menghapus data DB nyata).
 */
class PublicPagesTest extends TestCase
{
    public function test_public_index_pages_render(): void
    {
        $this->get('/')->assertOk();
        $this->get('/tentang-kami')->assertOk();
        $this->get('/program')->assertOk();
        $this->get('/galeri')->assertOk();
        $this->get('/kepengurusan')->assertOk();
        $this->get('/berita')->assertOk();
        $this->get('/kontak')->assertOk();
    }

    public function test_sitemap_renders(): void
    {
        $this->get('/sitemap.xml')->assertOk();
    }
}