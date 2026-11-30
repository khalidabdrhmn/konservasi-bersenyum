# KOBE Repository Audit

Dokumen: KOBE-AUDIT-001
Versi: 1.0
Tanggal audit: 30 November 2026
Branch saat audit: `main` (up to date dengan `origin/main`)
Working tree: bersih (tidak ada perubahan lokal)
Sumber persyaratan: `docs/PRD_KOBE.txt` (KOBE-PRD-001), `docs/TDD_KOBE.txt` (KOBE-TDD-001)

Audit ini **read-only**. Tidak ada source code aplikasi yang diubah. Dokumen ini hanya
mencatat kondisi aktual repository dengan bukti path file, class/method, dan route.

---

## 1. Ringkasan Kondisi Repository

Repository sudah merupakan aplikasi Laravel 12 yang berjalan (bukan proyek kosong).
Sudah ada pemisahan jelas antara website publik (`resources/views/frontend/*`,
`App\Http\Controllers\Frontend\*`) dan dashboard admin (`resources/views/admin/*`,
`App\Http\Controllers\Admin\*`).

Temuan tingkat tinggi:

- Migrasi target (`2026_11_24_100000_create_target_admin_modules_table.php`) **sudah
  ditambahkan** (positions, member_assignments, program_categories, gallery_items, tags,
  post_tag, contact_messages, activity_logs, kolom baru di members/programs/galleries/posts).
- Namun **konversi dual-schema belum tuntas**: kolom legacy (`is_active`, `category`
  string, `status`, `image`) masih dipakai controller/view, sedangkan kolom target
  (`status`, `program_category_id`, `publication_status`, `implementation_status`,
  `gallery_items`) sebagian besar belum dipakai.
- Backfill data legacy **hanya ada di seeder** (`TargetDataSeeder`), bukan di migration
  yang dapat diulang. Ini berisiko bila `migrate` dijalankan tanpa `db:seed`.
- Otorisasi masih berbasis `is_admin` (legacy) berdampingan dengan Spatie; belum ada
  permission granular per aksi.
- Testing praktis kosong (hanya 2 `ExampleTest` trivial).

Kesimpulan: fondasi target sudah **sebagian** tersedia, tetapi aplikasi **belum
menggunakan** struktur target secara konsisten. Status fitur = "ADA TAPI BELUM LENGKAP".

---

## 2. Stack Aktual (terverifikasi)

| Komponen | Sumber bukti | Status |
|---|---|---|
| Laravel | `composer.json` `laravel/framework ^12.0` | SUDAH ADA DAN TERBUKTI |
| PHP | `composer.json` `php ^8.2` | SUDAH ADA DAN TERBUKTI |
| Spatie Permission | `composer.json` `spatie/laravel-permission ^6.25`, `config/permission.php`, migration `2026_11_23_190121_create_permission_tables.php` | SUDAH ADA DAN TERBUKTI |
| Blade | `resources/views/**/*.blade.php` | SUDAH ADA DAN TERBUKTI |
| Bootstrap 5.3.3 | `resources/views/layouts/frontend.blade.php:22`, `layouts/admin.blade.php:24` (CDN) | SUDAH ADA DAN TERBUKTI |
| Bootstrap Icons 1.11.3 | `layouts/frontend.blade.php:24`, `layouts/admin.blade.php:29` (CDN) | SUDAH ADA DAN TERBUKTI |
| Google Fonts (DM Sans, Manrope) | `layouts/frontend.blade.php:28` | SUDAH ADA DAN TERBUKTI |
| Vite | `package.json` (`vite ^6`, `laravel-vite-plugin`) | ADA TAPI BELUM LENGKAP (tidak dipakai di layout frontend/admin; aset via CDN) |
| Tailwind CSS 4 | `package.json` (`tailwindcss ^4`, `@tailwindcss/vite`) | ADA TAPI BELUM LENGKAP (tidak terpakai di Blade; styling via CSS inline) |
| MySQL/MariaDB | `config/database.php` (default env) | PERLU VERIFIKASI MANUAL (nilai koneksi ada di `.env`) |

Catatan: `config/admin.php` menyimpan kredensial admin dari env (`ADMIN_EMAIL`,
`ADMIN_PASSWORD`). `AdminUserSeeder` melempar `RuntimeException` bila env kosong.

---

## 3. Peta Folder & Arsitektur

```
app/
  Http/
    Controllers/
      AuthController.php
      Frontend/  HomeController, AboutController, ProgramController,
                 GalleryController, PostController, KepengurusanController, ContactController
      Admin/     DashboardController, ManagementPeriodController, DivisionController,
                 PositionController, MemberController, MemberAssignmentController,
                 ProgramController, ProgramCategoryController, GalleryController,
                 GalleryItemController, PostController, TagController, UserController,
                 ContactMessageController, ActivityLogController, OrganizationProfileController
    Middleware/  AdminMiddleware, SecurityHeaders
    Requests/    (tidak ada — validasi inline di controller)
  Models/        15 model (lihat bagian 6)
  Policies/      (tidak ada)
bootstrap/app.php            registrasi alias `admin` + append SecurityHeaders
routes/web.php               seluruh route publik, auth, admin, sitemap
database/
  migrations/  18 file (lihat bagian 5)
  seeders/     DatabaseSeeder + 9 seeder (AdminUser, OrganizationProfile, Program,
               Gallery, ManagementPeriod, Division, Member, Post, TargetData)
resources/views/
  layouts/     frontend.blade.php, admin.blade.php, app.blade.php
  frontend/    home, about, kepengurusan, contact, programs, programs-detail,
               galleries, gallery-detail, posts/{index,show},
               programs/{index,show}, galleries/{index,show}  (duplikat, lihat 4.4)
  admin/       dashboard + 15 modul index/edit
  auth/login.blade.php, sitemap.blade.php, welcome.blade.php
tests/         Unit/ExampleTest, Feature/ExampleTest (trivial)
config/        admin.php, permission.php, dll (standar Laravel)
```

Pola arsitektur: **Fat controller + inline validation** (tanpa Form Request, tanpa
Policy, tanpa Service/Repository layer). Query langsung di controller. View admin
memakai AJAX (JSON) untuk sebagian besar CRUD.

---

## 4. Peta Route

### 4.1 Route Publik (`routes/web.php:36-68`)

| Method | URI | Name | Controller@method |
|---|---|---|---|
| GET | `/` | frontend.home | Frontend\HomeController@index |
| GET | `/tentang-kami` | frontend.about | Frontend\AboutController@index |
| GET | `/program` | frontend.programs | Frontend\ProgramController@index |
| GET | `/program/{program:slug}` | frontend.programs.show | Frontend\ProgramController@show |
| GET | `/galeri` | frontend.galleries | Frontend\GalleryController@index |
| GET | `/galeri/{gallery:slug}` | frontend.galleries.show | Frontend\GalleryController@show |
| GET | `/kepengurusan` | frontend.kepengurusan | Frontend\KepengurusanController@index |
| GET | `/berita` | frontend.posts | Frontend\PostController@index |
| GET | `/berita/{post:slug}` | frontend.posts.show | Frontend\PostController@show |
| GET | `/kontak` | frontend.contact | Frontend\ContactController@index |
| POST | `/kontak` | frontend.contact.store | Frontend\ContactController@store (throttle:10,1) |
| GET | `/sitemap.xml` | (closure) | query Program/Gallery/Post `status=published` |

### 4.2 Route Autentikasi (`routes/web.php:75-83`)

| Method | URI | Name | Controller@method | Catatan |
|---|---|---|---|---|
| GET | `/admin/login` | login | AuthController@showLogin | tanpa throttle |
| POST | `/admin/login` | login.process | AuthController@login | **tanpa throttle** (gap keamanan) |

### 4.3 Route Admin (`routes/web.php:90-303`)

Seluruh route admin berada dalam `Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')`.
Modul: `dashboard` (+`dashboard.statistics`), `logout`, `programs` (index/data/store/edit/update/destroy),
`galleries` (+items), `management-periods`, `divisions`, `members` (+assignments),
`posts`, `positions`, `program-categories`, `contact-messages`, `users`, `tags`,
`activity-logs`, `organization-profile`.

**Temuan**: tidak ada satu pun route admin yang memakai middleware permission Spatie
granular (mis. `permission:programs.publish`). Otorisasi hanya `auth` + `admin`
(lihat bagian 7).

### 4.4 Temuan View Duplikat / Dead Code

Controller frontend memakai view **flat lama**:
- `Frontend\ProgramController` → `frontend.programs`, `frontend.programs-detail`
- `Frontend\GalleryController` → `frontend.galleries`, `frontend.gallery-detail`
- `Frontend\PostController` → `frontend.posts.index`, `frontend.posts.show`

Sehingga view berbasis folder berikut **tidak dirujuk controller manapun** (dead code):
- `resources/views/frontend/programs/index.blade.php`
- `resources/views/frontend/programs/show.blade.php`
- `resources/views/frontend/galleries/index.blade.php`
- `resources/views/frontend/galleries/show.blade.php`

Status: **ADA TAPI BELUM LENGKAP** (duplikasi view, perlu keputusan mana yang dipakai).

---

## 5. Audit Migration & Skema Database

### 5.1 Daftar Migration

| File | Aksi |
|---|---|
| `0001_01_01_000000_create_users_table.php` | tabel users dasar |
| `0001_01_01_000001_create_cache_table.php` | cache |
| `0001_01_01_000002_create_jobs_table.php` | jobs |
| `create_sessions_table.php` | sessions |
| `2026_11_16_193406_create_organization_profiles_table.php` | organization_profiles |
| `2026_11_16_193416_create_programs_table.php` | programs (category string, status, image) |
| `2026_11_16_193422_create_galleries_table.php` | galleries (image NOT NULL, status enum) |
| `2026_11_16_193429_add_is_admin_to_users_table.php` | users.is_admin |
| `2026_11_23_190121_create_permission_tables.php` | tabel Spatie |
| `2026_11_24_000001_add_soft_deletes_to_programs_table.php` | softDeletes programs |
| `2026_11_24_000002_add_soft_deletes_to_galleries_table.php` | softDeletes galleries |
| `2026_11_24_000003_create_management_periods_table.php` | management_periods (is_active) |
| `2026_11_24_000004_create_divisions_table.php` | divisions (slug global unique) |
| `2026_11_24_000005_create_members_table.php` | members (name, position, management_period_id, division_id) |
| `2026_11_24_000006_create_posts_table.php` | posts (status, image) |
| `2026_11_24_100000_create_target_admin_modules_table.php` | **migrasi target** (lihat 5.3) |

### 5.2 Matriks Tabel Target vs Aktual

| Tabel | Migration pembentuk/perubahan | Kolom penting aktual | Relasi/FK | Unique/Index/SoftDelete | Model | Kesesuaian PRD/TDD |
|---|---|---|---|---|---|---|
| organization_profiles | `...193406` + target (vision/mission/tiktok) | name, tagline, logo_path, hero_*, about_*, vision, mission, email, phone, address, sosmed, footer_text | tidak ada FK | - | OrganizationProfile | **TIDAK SESUAI**: `tiktok` ada di DB tapi tak ada di `$fillable`/validasi (OrganizationProfile.php:9-28) |
| users | `...000000` + `...193429` (is_admin) | name, email, password, is_admin | - | email unique (default) | User (HasRoles) | **TIDAK SESUAI**: is_admin masih dipakai sebagai jalur otorisasi |
| management_periods | `...000003` + target (slug,status) | name, slug, start_date, end_date, is_active, status, description | user_id | slug unique; index is_active | ManagementPeriod | **TIDAK SESUAI**: is_active & status berdampingan; belum ada konversi/backfill di migration |
| divisions | `...000004` + target (management_period_id, sort_order) | name, slug, description, management_period_id, sort_order | management_period_id (nullOnDelete), user_id | **slug global unique** (bukan per-periode) | Division | **TIDAK SESUAI**: slug belum unik per periode; management_period_id nullable & tak diisi controller |
| positions | target | management_period_id, division_id, parent_position_id, name, slug, description, sort_order | period (cascade), division (nullOnDelete), parent (nullOnDelete) | unique(period_id, slug) | Position | **SUDAH ADA DAN TERBUKTI** (struktur sesuai TDD 4.1) |
| members | `...000005` + target (full_name, display_name, student_id, study_program, university, cohort_year, is_public) | name, position, management_period_id, division_id, slug, bio, photo, sosmed, start/end_date, full_name, student_id, is_public, dst | period, division, user | slug unique; softDelete | Member | **TIDAK SESUAI**: identitas+ jabatan masih tergabung; belum dipisah ke assignments |
| member_assignments | target | member_id, position_id, start_date, end_date, is_primary, sort_order, notes | member (cascade), position (cascade) | unique(member_id, position_id) | MemberAssignment | **SUDAH ADA** (tabel) tapi **belum dipakai** oleh MemberController |
| program_categories | target | name, slug, description, sort_order | - | slug unique | ProgramCategory | SUDAH ADA DAN TERBUKTI |
| programs | `...193416` + target (management_period_id, program_category_id, implementation_status, publication_status) | title, slug, category(string), status, image, publication_status, implementation_status, program_category_id | user, period, category | slug unique; softDelete; index(status,published_at) | Program | **TIDAK SESUAI**: dual category/status; relasi `category()` ter-shadow attr `category` |
| galleries | `...193422` + target (management_period_id, program_id, publication_status) | title, slug, description, image( NOT NULL), event_date, status, publication_status | user, period, program | slug unique; softDelete | Gallery | **TIDAK SESUAI**: `image` masih NOT NULL & wajib; gallery_items belum dipakai frontend |
| gallery_items | target | gallery_id, media_type, file_path, thumbnail_path, caption, alt_text, sort_order | gallery (cascade) | - | GalleryItem | SUDAH ADA (tabel) tapi **belum dipakai** frontend/admin gallery utama |
| posts | `...000006` + target (management_period_id, post_type, publication_status) | title, slug, excerpt, content, image, status, post_type, publication_status, published_at | user, period | slug unique; softDelete; index(status,published_at) | Post | **TIDAK SESUAI**: dual status/publication_status; post_type default tapi tak dipakai |
| tags | target | name, slug | - | slug unique | Tag | SUDAH ADA (tabel) tapi **tak ada relasi ke post di UI** |
| post_tag | target | post_id, tag_id | cascade | primary(post_id,tag_id) | (pivot) | SUDAH ADA (tabel) tapi **tak dipakai** |
| contact_messages | target | name, email, phone, subject, message, status, admin_note, handled_by, handled_at | handled_by (nullOnDelete) | index status | ContactMessage | SUDAH ADA DAN TERBUKTI |
| activity_logs | target | user_id, event, subject_type, subject_id, description, properties(json), ip_address, created_at | user (nullOnDelete) | index event/subject | ActivityLog | **TIDAK SESUAI**: tabel ada tapi **tidak pernah diisi** (tak ada penulis log) |
| roles/permissions/model_has_* | `...190121` | Spatie standar | - | - | (Spatie) | SUDAH ADA |
| cache/jobs/sessions | standar | - | - | - | - | SUDAH ADA (infrastruktur) |

### 5.3 Rincian Migrasi Target (`2026_11_24_100000...`)

Yang sudah dilakukan migrasi target:
- `management_periods`: tambah `slug` (nullable unique) + `status` (nullable index). **Tidak** hapus `is_active`. **Tidak** backfill status dari is_active.
- `divisions`: tambah `management_period_id` (nullable nullOnDelete) + `sort_order`. **Tidak** ubah unique slug jadi per-periode.
- `positions`: buat tabel + FK parent (nullOnDelete) + unique(period_id, slug).
- `member_assignments`: buat tabel + unique(member_id, position_id).
- `program_categories`: buat tabel.
- `programs`: tambah `management_period_id`, `program_category_id`, `implementation_status`(default planned), `publication_status`(nullable). **Tidak** hapus `category`/`status`. **Tidak** backfill.
- `galleries`: tambah `management_period_id`, `program_id`, `publication_status`. **Tidak** hapus `image`(NOT NULL)/`status`. **Tidak** backfill ke gallery_items.
- `gallery_items`: buat tabel.
- `posts`: tambah `management_period_id`, `post_type`(default article), `publication_status`. **Tidak** hapus `status`. **Tidak** backfill.
- `tags`, `post_tag`, `contact_messages`, `activity_logs`: buat tabel.
- `organization_profiles`: tambah `vision`, `mission`, `tiktok`.
- `members`: tambah `full_name`, `display_name`, `student_id`, `study_program`, `university`, `cohort_year`, `is_public`. **Tidak** hapus kolom legacy. **Tidak** backfill assignments.

**Risiko rollback**: `down()` migrasi target hanya `dropIfExists` tabel baru
(activity_logs, contact_messages, post_tag, tags, gallery_items, program_categories,
member_assignments, positions). Kolom yang ditambahkan ke tabel existing (slug, status,
management_period_id, program_category_id, publication_status, implementation_status,
post_type, vision, mission, tiktok, full_name, dst) **tidak di-drop** saat rollback →
rollback tidak bersih (kolom tertinggal).

### 5.4 Backfill (di seeder, bukan migration)

`database/seeders/TargetDataSeeder.php` melakukan backfill:
- period: isi `slug`, set `status` dari `is_active` (baris 19-33).
- member: `full_name = name`, `is_public = false` untuk yang full_name null (baris 35-39).
- program: `publication_status = status`, `implementation_status = planned` (baris 41-45).
- gallery: `publication_status = status`, buat `gallery_items` dari `image` (baris 47-60).
- post: `publication_status = status`, `post_type = article` (baris 62-66).

**Gap**: backfill tidak mengisi `divisions.management_period_id`, tidak membuat
`member_assignments` dari member legacy, tidak mengisi `program_category_id` dari
string `category`, tidak mengisi `management_period_id` pada programs/galleries/posts.
Backfill bergantung pada `db:seed`, bukan migration idempoten.

---

## 6. Audit Model & Relasi Eloquent

| Model | Relasi | Temuan |
|---|---|---|
| User | HasRoles, programs, galleries | `is_admin` di fillable/casts; belum ada relasi posts/members |
| ManagementPeriod | members, user, divisions, positions | `is_active` & `status` dua-duanya di fillable; belum ada scope `active()` |
| Division | members, user, period, positions | relasi `period()` ada; belum ada unique per-periode di model |
| Position | period, division, parent, assignments | OK |
| Member | period, division, user, assignments | masih punya `name`,`position`,`management_period_id`; `assignments` ada tapi tak dipakai controller |
| MemberAssignment | member, position | OK |
| ProgramCategory | programs | OK |
| Program | user, period, category(BelongsTo ProgramCategory), galleries | **KONFLIK**: `category` ada di `$fillable` (string) DAN method `category()` (relasi). Akses `$program->category` mengembalikan **atribut string**, bukan relasi → relasi ter-shadow (Program.php:20,50-53) |
| Gallery | user, period, program, items | `image`,`status` legacy masih di fillable |
| GalleryItem | gallery | OK |
| Post | user, period, tags | `status` legacy masih di fillable |
| Tag | posts | OK |
| ContactMessage | handler | OK |
| ActivityLog | user | `timestamps=false`, properties cast array; OK |
| OrganizationProfile | - | `tiktok` tidak di fillable |

---

## 7. Audit Keamanan, Otorisasi & Permission

| Area | Temuan | Bukti | Status |
|---|---|---|---|
| AdminMiddleware | Masih `is_admin` ATAU Spatie role | `AdminMiddleware.php:23` | TIDAK SESUAI PRD (Spatie harus sumber utama) |
| AuthController login | `is_admin` ATAU role | `AuthController.php:43` | TIDAK SESUAI |
| AuthController showLogin | cek `is_admin` saja | `AuthController.php:13` | TIDAK SESUAI |
| UserController store | selalu set `is_admin = true` | `UserController.php:30` | TIDAK SESUAI (menyubordinasi Spatie) |
| Route admin | hanya `['auth','admin']`, tanpa permission granular | `routes/web.php:90,141` | TIDAK SESUAI TDD 6.2 |
| Permission seeder | coarse (`periods.manage`, `programs.manage`, dst) | `AdminUserSeeder.php:41-49` | TIDAK SESUAI TDD 6.2 (perlu view/create/update/publish/archive) |
| Login throttle | tidak ada | `routes/web.php:80-83` | BELUM ADA (PRD: rate limit auth) |
| Contact throttle | ada `throttle:10,1` | `routes/web.php:67` | SUDAH ADA |
| CSRF | form pakai `@csrf` | view admin/frontend | SUDAH ADA |
| Security headers | X-Content-Type-Options, X-Frame-Options, Referrer-Policy, Permissions-Policy | `SecurityHeaders.php` + `bootstrap/app.php:18` | SUDAH ADA |
| Upload gallery item | `file` diterima tanpa validasi MIME per `media_type` | `GalleryItemController.php:21-28` | ADA TAPI BELUM LENGKAP (risiko upload) |
| Privasi anggota publik | tidak filter `is_public` | `KepengurusanController.php:16-20`, `kepengurusan.blade.php` | TIDAK SESUAI PRD (NIM/email/telepon & is_public) |
| Activity log | tak ada penulis log | (tidak ada pemanggilan ActivityLog::create) | BELUM ADA (FR-09) |
| Policy | tidak ada `app/Policies` | - | BELUM ADA |

---

## 8. Audit Website Publik

| Halaman | Controller | Query aktual | View | Temuan |
|---|---|---|---|---|
| Beranda | HomeController | Program `status=published` take 3; Gallery `status=published` take 6 | `frontend.home` | TIDAK SESUAI (pakai `status`, bukan `publication_status`); tanpa eager load (N+1 potensial); body font override Segoe UI (home.blade.php:17-20) inkonsisten dengan DM Sans |
| Tentang | AboutController | OrganizationProfile::first | `frontend.about` | SUDAH ADA; `vision`/`mission` belum tentu ditampilkan (perlu verifikasi view) |
| Program | Frontend\ProgramController | `status=published`; related pakai `category` string | `frontend.programs`, `frontend.programs-detail` | TIDAK SESUAI (legacy); view folder baru dead code |
| Galeri | Frontend\GalleryController | `status=published`; `image` | `frontend.galleries`, `frontend.gallery-detail` | TIDAK SESUAI (legacy; gallery_items tak dipakai) |
| Kepengurusan | KepengurusanController | `is_active=true`; Member `management_period_id` + `division`; order `position`,`name` | `frontend.kepengurusan` | TIDAK SESUAI (legacy; is_public tak difilter; assignments tak dipakai) |
| Berita | Frontend\PostController | `status=published` + published_at | `frontend.posts.index/show` | TIDAK SESUAI (pakai `status`, bukan `publication_status`) |
| Kontak | ContactController | create ContactMessage | `frontend.contact` | SUDAH ADA (validasi + throttle); honeypot belum ada |
| Sitemap | closure | Program/Gallery/Post `status=published` | `sitemap` | TIDAK SESUAI (legacy) |

Navbar (`layouts/frontend.blade.php:667-773`): Beranda, Tentang Kami, Program, Galeri,
Kepengurusan, Berita, Kontak + CTA "Hubungi Kami". Footer (`:789-950`): brand, navigasi,
kontak, sosmed, copyright. **Belum ada** section pengumuman/agenda terpisah (PRD: agenda
cukup direpresentasikan programs — perlu keputusan).

Homepage saat ini: Hero, About singkat, Program unggulan, Galeri, CTA (5 section).
**Belum ada** section kepengurusan, pengumuman, agenda, berita di homepage (gap vs
rencana UI di prompt).

SEO: meta description/keywords/og/robots ada (`layouts/frontend.blade.php:592-609`),
sitemap ada. Aksesibilitas: sebagian `aria-label` ada. Responsivitas: breakpoint
1199/991/767/576 ada.

---

## 9. Audit Dashboard Admin

| Modul | Controller | Status | Temuan |
|---|---|---|---|
| Dashboard | DashboardController | ADA TAPI BELUM LENGKAP | statistik pakai `status` legacy; view AJAX |
| Periode | ManagementPeriodController | ADA | dual is_active/status; transaksi single-active OK; destroy guard OK |
| Divisi | DivisionController | TIDAK SESUAI | `management_period_id` tak diisi; slug global |
| Jabatan | PositionController | SUDAH ADA | validasi periode divisi/parent OK; cegah self-parent; belum cegah siklus |
| Anggota | MemberController | TIDAK SESUAI | masih legacy; tak buat assignment; is_public tak di-set |
| Assignment | MemberAssignmentController | SUDAH ADA | updateOrCreate; belum validasi periode match |
| Program | Admin\ProgramController | TIDAK SESUAI | pakai `category` string + `status`; program_category_id/publication_status/implementation_status tak dipakai |
| Kategori | ProgramCategoryController | SUDAH ADA | OK |
| Galeri | Admin\GalleryController | TIDAK SESUAI | `image` wajib; `status` legacy; gallery_items tak dibuat otomatis |
| Item Media | GalleryItemController | ADA TAPI BELUM LENGKAP | validasi MIME per tipe belum ketat |
| Post | Admin\PostController | TIDAK SESUAI | `status` legacy; post_type/publication_status tak dipakai; tag tak ditautkan |
| Tag | TagController | ADA TAPI BELUM LENGKAP | tak ada update; tak ada penautan ke post |
| Pengguna | UserController | TIDAK SESUAI | selalu is_admin=true; role sync OK |
| Pesan | ContactMessageController | SUDAH ADA | OK |
| Activity Log | ActivityLogController | ADA TAPI BELUM LENGKAP | read-only; tak ada penulis |
| Profil | OrganizationProfileController | ADA TAPI BELUM LENGKAP | `tiktok` tak divalidasi |

---

## 10. Audit Testing

| File | Isi | Status |
|---|---|---|
| `tests/Unit/ExampleTest.php` | `assertTrue(true)` | trivial |
| `tests/Feature/ExampleTest.php` | GET `/` → 200 | trivial |

Tidak ada test untuk: single active period, multi-assignment lintas periode, multi-jabatan,
program draft/published + implementation status, album multi-media, permission, privasi
is_public, soft delete, migration legacy, upload, form kontak, activity log.

Status: **BELUM ADA** (testing efektif).

---

## 11. Daftar Gap terhadap PRD/TDD (dengan bukti)

1. **Dual-schema belum dikonversi** — `is_active`+`status` (ManagementPeriod fillable),
   `category` string + `program_category_id` (Program.php:20,50), `status`+
   `publication_status` (Program/Gallery/Post fillable), `image`+`gallery_items`
   (Gallery fillable, GalleryController). Backfill hanya di `TargetDataSeeder`.
2. **Divisi tanpa periode** — `DivisionController::store/update` tak set
   `management_period_id` (DivisionController.php:54-104); `divisions.slug` global unique
   (migration `...000004:16`) vs TDD 4.1 "slug unik per periode".
3. **Normalisasi anggota belum tuntas** — `MemberController` masih pakai
   `name`/`position`/`management_period_id` (MemberController.php:69-98); tak membuat
   `member_assignments`; tak ada backfill assignment.
4. **Otorisasi belum berbasis Spatie murni** — `AdminMiddleware.php:23`,
   `AuthController.php:13,43`, `UserController.php:30`; route admin tanpa permission
   granular (`routes/web.php:90`); permission coarse (`AdminUserSeeder.php:41-49`).
5. **Privasi anggota publik bocor** — `KepengurusanController.php:16-20` &
   `kepengurusan.blade.php` tak filter `is_public` (PRD 6: NIM/email/telepon & is_public).
6. **Query publik pakai status legacy** — `HomeController.php:16,22`,
   `Frontend\ProgramController.php:12,22,24`, `Frontend\GalleryController.php:12,22`,
   `routes/web.php:307,310,313` (sitemap).
7. **Activity log tak pernah diisi** — tak ada `ActivityLog::create` di controller manapun
   (FR-09 belum berfungsi).
8. **Konflik `category` attr vs relasi** — `Program.php:20` (fillable) & `:50-53`
   (relasi) → `$program->category` mengembalikan string, relasi ter-shadow.
9. **View duplikat/dead code** — `frontend/programs/{index,show}`,
   `frontend/galleries/{index,show}` tak dipakai controller.
10. **Testing efektif kosong** — hanya 2 `ExampleTest` trivial.
11. **Rollback migration target tidak bersih** — `down()` tak drop kolom tambahan
    (2026_11_24_100000...:191-201).
12. **Login tanpa throttle** — `routes/web.php:80-83`.
13. **Upload gallery item tanpa validasi MIME ketat** — `GalleryItemController.php:21-28`.
14. **`tiktok` tak dikelola** — migrasi target menambah kolom, tapi
    `OrganizationProfile.php:9-28` & `OrganizationProfileController.php:21-40` tak mencakup.
15. **N+1 potensial** — `HomeController` tanpa eager load; view kepengurusan akses
    `member->division` (sudah eager load `division`, OK) tetapi program/galeri beranda
    belum.

---

## 12. Risiko Kritis & Keputusan yang Dibutuhkan

### Risiko Kritis
- **Kehilangan data**: migrasi target additive (aman) tetapi backfill di seeder; bila
  `migrate` dijalankan tanpa `db:seed` pada data lama, kolom target null → fitur baru
  kosong. `gallery.image` NOT NULL + `gallery_items` kosong → galeri baru tak punya cover.
- **Konflik unique slug divisi**: mengubah ke unik per-periode butuh migrasi data
  (slug lama bisa bentrok lintas periode) → risiko gagal migrasi.
- **Privasi**: `is_public=false` belum dihormati frontend → kebocoran data anggota.
- **Otorisasi**: `is_admin` masih membuka akses; konversi ke Spatie tanpa seed
  super-admin matang → risiko lockout admin.
- **Rollback**: `down()` tak bersih → rollback menyisakan kolom.

### Keputusan yang Memerlukan Persetujuan Pemilik Produk
1. Strategi konversi `is_active` → `status`: pertahankan `is_active` sebagai sementara
   (additive) atau migrasi penuh + drop `is_active` (destruktif, butuh backup)?
2. `divisions.slug`: ubah ke unik per-periode (butuh backfill slug) atau pertahankan
   global?
3. `members`: kapan drop kolom legacy (`name`,`position`,`management_period_id`) setelah
   `member_assignments` terisi? Butuh konfirmasi data lama.
4. `programs.category` string: migrasi ke `program_category_id` lalu drop `category`?
5. `galleries.image` NOT NULL: jadikan nullable setelah `gallery_items` terisi?
6. Privasi anggota: konfirmasi default `is_public=false` untuk semua data lama.
7. Permission granular: set daftar permission final (view/create/update/publish/archive)
   per modul.
8. View frontend: pakai view flat lama atau view folder baru (hapus salah satu)?

---

## 13. Ringkasan Status per Modul

| Modul | Status |
|---|---|
| Autentikasi | ADA TAPI BELUM LENGKAP (is_admin + Spatie; tanpa throttle) |
| Otorisasi granular | BELUM ADA |
| Periode | ADA TAPI BELUM LENGKAP (dual is_active/status) |
| Divisi | TIDAK SESUAI (tanpa periode; slug global) |
| Jabatan | SUDAH ADA |
| Anggota | TIDAK SESUAI (legacy; assignment tak dipakai) |
| Assignment | SUDAH ADA (tabel+controller) |
| Program | TIDAK SESUAI (dual category/status) |
| Galeri | TIDAK SESUAI (image NOT NULL; items tak dipakai) |
| Post | TIDAK SESUAI (dual status) |
| Tag | ADA TAPI BELUM LENGKAP (tanpa relasi post) |
| Kontak | SUDAH ADA |
| Activity Log | BELUM ADA (penulis) |
| Profil Organisasi | ADA TAPI BELUM LENGKAP (tiktok) |
| Homepage | ADA TAPI BELUM LENGKAP (5 section; query legacy) |
| Testing | BELUM ADA |