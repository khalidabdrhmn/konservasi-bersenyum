# KOBE Component Inventory

Dokumen: KOBE-UI-002
Versi: 1.0
Tanggal: 30 November 2026
Sumber: `resources/views/layouts/frontend.blade.php`, `resources/views/frontend/*`,
`resources/views/admin/*`, `public/js/admin-crud.js`

---

## 1. Design Token (layout frontend)

| Token | Nilai | Penggunaan |
|---|---|---|
| `--primary` | `#102f50` | Navy utama (navbar, tombol, judul) |
| `--primary-dark` | `#0a2038` | Topbar, footer, gradien |
| `--primary-light` | `#eaf1f7` | Latar lembut |
| `--gold` | `#e5b94f` | Aksen, hover, ikon |
| `--gold-dark` | `#b68b2f` | Aksen gelap |
| `--text` | `#263445` | Teks badan |
| `--muted` | `#718096` | Teks sekunder |
| `--border` | `#e7edf2` | Garis pemisah |
| `--white` | `#ffffff` | Latar |

Font: `DM Sans` (badan), `Manrope` (heading). Bootstrap 5.3.3 + Bootstrap Icons 1.11.3 (CDN).

---

## 2. Komponen Layout (dipakai ulang)

| Komponen | Kelas | Lokasi |
|---|---|---|
| Topbar | `.topbar`, `.topbar-info`, `.topbar-social` | `layouts/frontend.blade.php` |
| Navbar | `.main-navbar`, `.navbar-brand`, `.nav-link`, `.navbar-contact` | idem |
| Tombol primer | `.btn-primary-custom` | idem |
| Judul section | `.section-title` | idem |
| Section konten | `.content-section` | idem |
| Footer | `.site-footer`, `.footer-main`, `.footer-heading`, `.footer-links`, `.footer-contact-list`, `.footer-social`, `.footer-bottom` | idem |

---

## 3. Komponen Halaman Publik (frontend)

| Komponen | File | Keterangan |
|---|---|---|
| Hero + statistik | `frontend/home.blade.php` | Section hero, hitung dari DB |
| Card program | `frontend/home.blade.php`, `programs.blade.php` | Badge `implementation_status` |
| Card agenda | `frontend/home.blade.php` | Post `post_type=agenda` |
| Card pengumuman | `frontend/home.blade.php` | Post `post_type=pengumuman` |
| Card berita | `frontend/home.blade.php`, `posts.blade.php` | Post published |
| Card kepengurusan | `frontend/home.blade.php`, `kepengurusan.blade.php` | `is_public=true`, filter periode |
| Grid album galeri | `frontend/galleries.blade.php`, `gallery-detail.blade.php` | `gallery_items` + fallback cover |
| Detail program | `frontend/programs-detail.blade.php` | Kategori relasi + badge status |
| Detail post | `frontend/posts/show.blade.php` | Tag via `post_tag` |
| Profil visi/misi | `frontend/about.blade.php` | Gradien navy/gold |
| Form kontak | `frontend/contact.blade.php` | Honeypot + throttle |

---

## 4. Komponen Admin (dashboard)

| Komponen | File | Keterangan |
|---|---|---|
| Tabel AJAX + modal CRUD | `public/js/admin-crud.js` | Generik: `management-periods`, `divisions`, `members`, `posts` |
| Preview media | `admin/gallery-items/index.blade.php` | image/video/document + `sort_order` |
| Checkbox publik | `admin/members/index.blade.php` | `is_public` wiring |
| Field sosmed | `admin/organization-profile/edit.blade.php` | instagram/facebook/youtube/tiktok |
| Statistik dashboard | `Admin\DashboardController` | `publication_status` + fallback `status` |

---

## 5. Rekomendasi Lanjutan (P2)

- Ekstrak card publik menjadi partial Blade (`partials/card-program`, dll) bila duplikasi meningkat.
- Pindahkan CSS inline `home.blade.php` (808 baris) ke `public/css` bila Vite diaktifkan.
- Konsistensi ikon: gunakan satu set (Bootstrap Icons) di seluruh halaman.