# KOBE UI Page Map

Dokumen: KOBE-UI-001
Versi: 1.0
Tanggal: 30 November 2026
Sumber: `docs/PRD_KOBE.txt`, `docs/TDD_KOBE.txt`, `docs/KOBE_REPOSITORY_AUDIT.md`,
`resources/views/**`, `routes/web.php`

Dokumen ini memetakan halaman, section, komponen, dan sumber data backend untuk
website publik dan dashboard admin KOBE. Referensi visual Univet
(`https://univet.rstheme.com/blue/`) hanya untuk pola layout/hierarki, **bukan** untuk
menyalin aset/identitas. Identitas KOBE (navy #102f50 / gold #e5b94f) dipertahankan.

---

## 1. Sitemap Website Publik

```
/ (Beranda)                         frontend.home
/tentang-kami                       frontend.about
/program                            frontend.programs
/program/{slug}                     frontend.programs.show
/galeri                             frontend.galleries
/galeri/{slug}                      frontend.galleries.show
/kepengurusan                       frontend.kepengurusan
/berita                             frontend.posts
/berita/{slug}                      frontend.posts.show
/kontak                             frontend.contact (GET form, POST store)
/sitemap.xml                        (closure)
/admin/login                        login
```

Navigasi utama (navbar): Beranda, Tentang Kami, Program, Galeri, Kepengurusan, Berita,
Kontak + CTA "Hubungi Kami".

---

## 2. Struktur Section Homepage (target)

Status: sebagian sudah ada (5 section), sebagian gap (data belum tersedia).

| # | Section | Status | Sumber data | Backend |
|---|---|---|---|---|
| 1 | Navbar + topbar | SUDAH ADA | OrganizationProfile (email, address, sosmed) | `layouts/frontend.blade.php` |
| 2 | Hero (headline, deskripsi, gambar, CTA) | SUDAH ADA | OrganizationProfile (hero_*) + asset hero | `HomeController@index` |
| 3 | Profil singkat / About | SUDAH ADA | OrganizationProfile (about_*) | `HomeController@index` |
| 4 | Visi & Misi / nilai | ADA TAPI BELUM LENGKAP (kolom vision/mission ada, view perlu dirapikan) | OrganizationProfile (vision, mission) | `HomeController@index` |
| 5 | Program unggulan | SUDAH ADA (query legacy `status`) | Program (3 teratas) | `HomeController@index` |
| 6 | Kepengurusan / periode aktif | BELUM ADA di homepage | Member + MemberAssignment + Position + ManagementPeriod | perlu tambah query |
| 7 | Pengumuman / agenda | BELUM ADA (perlu keputusan: pakai Post post_type=pengumuman atau Program) | Post/Program | perlu keputusan |
| 8 | Dokumentasi / galeri | SUDAH ADA (query legacy) | Gallery (6 teratas) + GalleryItem | `HomeController@index` |
| 9 | Berita & artikel terbaru | BELUM ADA di homepage | Post (published) | perlu tambah query |
| 10 | CTA kontak / kerja sama | SUDAH ADA | - | `frontend.home` |
| 11 | Footer | SUDAH ADA | OrganizationProfile + navigasi + sosmed | `layouts/frontend.blade.php` |

Catatan gap: section 6, 7, 9 belum ada query/controller; jangan memakai data dummy.

---

## 3. Daftar Halaman Detail

| Halaman | Route | View aktual | Data |
|---|---|---|---|
| Detail Program | `frontend.programs.show` | `frontend.programs-detail` | Program + related (category string) |
| Detail Galeri | `frontend.galleries.show` | `frontend.gallery-detail` | Gallery (image) — gallery_items belum dipakai |
| Detail Berita | `frontend.posts.show` | `frontend.posts.show` | Post + tags |
| Detail Anggota | (belum ada) | - | - (usulan: profil anggota publik) |

View folder baru (`programs/show`, `galleries/show`) saat ini **dead code** — perlu
keputusan memakai view flat lama atau folder baru (lihat audit 4.4).

---

## 4. Struktur Navigasi / Navbar / Footer

### Navbar (frontend)
- Topbar: email, address, sosmed (instagram/facebook/youtube) — `layouts/frontend.blade.php:618-660`.
- Main navbar: brand (logo + nama + caption), 7 link, CTA "Hubungi Kami" — `:667-773`.
- Pola referensi Univet: dropdown navigasi terstruktur (opsional, bila section bertambah).
- Mobile: hamburger (navbar-expand-lg), breakpoint 991/767/576.

### Footer (frontend)
- Brand + deskripsi + sosmed.
- Navigasi (7 link).
- Kontak (address, email, phone).
- Copyright + tagline.
- Pola: 4 kolom (col-lg-5/3/4) responsif.

---

## 5. Inventaris Komponen UI Reusable

| Komponen | Lokasi | Sumber data | Catatan |
|---|---|---|---|
| Topbar | `layouts/frontend.blade.php` | OrganizationProfile | reusable |
| Navbar + CTA | `layouts/frontend.blade.php` | OrganizationProfile, route | reusable |
| Footer | `layouts/frontend.blade.php` | OrganizationProfile | reusable |
| Hero | `frontend/home.blade.php` | OrganizationProfile hero_* | reusable |
| Section title | `layouts/frontend.blade.php` (`.section-title`) | - | reusable |
| Card program | `frontend/home.blade.php`, `frontend/programs*` | Program | reusable (perlu standarisasi) |
| Card galeri | `frontend/home.blade.php`, `frontend/galleries*` | Gallery + GalleryItem | reusable |
| Card kepengurusan | `frontend/kepengurusan.blade.php` | Member + Assignment + Position | reusable (perlu is_public) |
| Card berita | `frontend/posts/index` | Post + Tag | reusable |
| Card agenda/pengumuman | (belum ada) | Post/Program | usulan |
| Button (`.btn-primary-custom`, `.btn-kobe-gold`) | `layouts/frontend.blade.php`, `home.blade.php` | - | reusable |
| Form kontak | `frontend/contact.blade.php` | - | reusable |
| Badge status | view admin | status/publication_status | reusable |

Design token (dari kode aktual):
- Warna: `--primary #102f50`, `--primary-dark #0a2038`, `--primary-light #eaf1f7`,
  `--gold #e5b94f`, `--gold-dark #b68b2f`, `--text #263445`, `--muted #718096`.
- Font: DM Sans (body), Manrope (heading) — `layouts/frontend.blade.php:28,52,59`.
  **Inkonsistensi**: `home.blade.php:17-20` override body → Segoe UI (perlu dirapikan).
- Container: Bootstrap `.container`; section padding `85px` (desktop) / `55px` (mobile).
- Heading: `clamp(2.8rem,5.5vw,4.8rem)` hero; `.section-title` Manrope 800.
- Button: radius 4px, padding 12–14px/22–27px.
- Card: `border-0 shadow-sm`, radius default.
- Breakpoint: 1199.98 / 991.98 / 767.98 / 576.

---

## 6. Data Source / Backend per Komponen

| Komponen | Model/Relasi | Query saat ini | Target |
|---|---|---|---|
| Hero | OrganizationProfile | `first()` | sama |
| Program unggulan | Program | `status=published` take 3 | `publication_status=published` + eager load category |
| Galeri | Gallery + items | `status=published` take 6 | `publication_status=published` + `with('items')` |
| Kepengurusan | Member + Assignment + Position + Period | `is_active` + `management_period_id` | `status=active` + `assignments.position` + filter `is_public` |
| Berita | Post + tags | `status=published` | `publication_status=published` + `published_at<=now` + `with('tags')` |
| Kontak | ContactMessage | create | sama + honeypot |
| Footer/Navbar | OrganizationProfile | `first()` | sama (+tiktok) |

---

## 7. Layout Dashboard Admin (terpisah)

Desain admin **berbeda** dari publik (maroon/gold, sidebar). Tidak boleh dicampur.

### Sidebar (admin)
- Merk + navigasi modul (Bootstrap Offcanvas pada mobile).
- Modul: Dashboard, Periode, Divisi, Jabatan, Anggota, Assignment, Program, Kategori,
  Galeri, Item Media, Post, Tag, Profil, Pesan, Pengguna, Activity Log.
- Palet admin: `--maroon #801629`, `--maroon-dark #5d1020`, `--gold #f0cf68`,
  `--cream #fff9e8`, `--body-bg #f8f7f4` (`layouts/admin.blade.php:38-53`).
- Font admin: Arial/Helvetica (`:69`).

### Halaman Admin

| Halaman | View | Sumber data | Aksi |
|---|---|---|---|
| Dashboard | `admin/dashboard` | statistik AJAX | ringkasan |
| Periode | `admin/management-periods/index` | ManagementPeriod | CRUD AJAX |
| Divisi | `admin/divisions/index` | Division | CRUD AJAX |
| Jabatan | `admin/positions/index` | Position + Period + Division | store/update/delete |
| Anggota | `admin/members/index` | Member + Period + Division | CRUD AJAX |
| Assignment | `admin/member-assignments/index` | MemberAssignment + Position | store/delete |
| Program | `admin/programs/index` | Program | CRUD AJAX |
| Kategori | `admin/program-categories/index` | ProgramCategory | store/update/delete |
| Galeri | `admin/galleries/index` | Gallery | CRUD AJAX |
| Item Media | `admin/gallery-items/index` | GalleryItem | store/delete |
| Post | `admin/posts/index` | Post + User | CRUD AJAX |
| Tag | `admin/tags/index` | Tag | store/delete |
| Profil | `admin/organization-profile/edit` | OrganizationProfile | update |
| Pesan | `admin/contact-messages/index` | ContactMessage | update/delete |
| Pengguna | `admin/users/index` | User + Role | CRUD |
| Activity Log | `admin/activity-logs/index` | ActivityLog | read-only |

Catatan: sebagian besar CRUD admin memakai AJAX (JSON) dengan route `*.data`, `*.store`,
`*.edit`, `*.update`, `*.destroy` (lihat `routes/web.php`).

---

## 8. Catatan Responsive (desktop / tablet / mobile)

| Layar | Perilaku |
|---|---|
| Desktop (≥1200) | Navbar penuh, topbar tampil, footer 4 kolom, section padding 85px |
| Tablet (992–1199) | Nav link lebih rapat, brand max 250px, topbar masih tampil |
| Mobile (<992) | Topbar disembunyikan, navbar collapse (hamburger), footer menumpuk, section padding 55px |
| Mobile kecil (<576) | Brand/caption mengecil, footer center, logo 36px |

Rekomendasi: mobile-first; gunakan grid Bootstrap; hindari CSS inline duplikat; standarkan
token; uji pada 360/768/1024/1440.

---

## 9. Ringkasan Gap UI

- Homepage belum punya section kepengurusan, pengumuman/agenda, berita (data tersedia
  sebagian; agenda perlu keputusan).
- Query publik masih legacy (`status`/`is_active`) → perlu `publication_status`/`status=active`.
- Privasi `is_public` belum diterapkan pada card kepengurusan.
- Inkonsistensi font (Segoe UI di home vs DM Sans di layout).
- View duplikat (flat lama vs folder baru) → perlu keputusan.
- `tiktok` belum tampil di footer/topbar.
- Komponen agenda/pengumuman belum ada (usulan, butuh persetujuan).