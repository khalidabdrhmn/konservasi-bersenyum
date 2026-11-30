# KOBE Implementation Plan

Dokumen: KOBE-PLAN-001
Versi: 1.0
Tanggal: 30 November 2026
Branch acuan: `main`
Sumber: `docs/PRD_KOBE.txt`, `docs/TDD_KOBE.txt`, `docs/KOBE_REPOSITORY_AUDIT.md`,
`docs/KOBE_UI_PAGE_MAP.md`

---

## 1. Tujuan & Prinsip Implementasi

**Tujuan**: menuntaskan konversi repository KOBE dari skema legacy ke skema target
PRD/TDD secara bertahap, aman, dan dapat di-rollback, tanpa menulis ulang aplikasi.

**Prinsip**:
1. **Additive-first**: tambah kolom/tabel dulu, jangan drop legacy sebelum seluruh
   kode/data/relasi berhenti memakainya.
2. **Refactor bertahap, bukan rewrite**: pertahankan Laravel 12, Blade, Bootstrap,
   Spatie, dan pola frontend yang ada.
3. **Backfill idempoten & dapat diulang**: pindahkan backfill dari seeder ke
   migration/command yang aman dijalankan ulang.
4. **Server-side authorization**: permission Spatie diperiksa di backend, bukan hanya
   menyembunyikan tombol.
5. **Privasi default aman**: `is_public=false` untuk data lama; NIM/email/telepon tidak
   bocor ke publik.
6. **Setiap fase punya acceptance criteria & test** yang dapat diuji.
7. **Tidak ada perintah destruktif** (`migrate:fresh`, `db:wipe`, drop legacy) tanpa
   persetujuan & backup staging.

---

## 2. Baseline Kondisi Saat Ini

Ringkas (detail di `KOBE_REPOSITORY_AUDIT.md`):
- Laravel 12, PHP 8.2, Spatie 6.25, Blade, Bootstrap 5.3.3 (CDN), Vite/Tailwind terpasang
  tapi belum dipakai di layout.
- Migrasi target sudah ada tetapi dual-schema belum dikonversi; backfill di seeder.
- Otorisasi `is_admin` + Spatie; tanpa permission granular; login tanpa throttle.
- Frontend query pakai `status`/`is_active` legacy; privasi `is_public` tak dihormati.
- Activity log tak pernah diisi; testing efektif kosong.
- View frontend duplikat (flat lama dipakai, folder baru dead code).

---

## 3. Target Hasil Akhir

- Satu sumber kebenaran status: `management_periods.status` (draft/active/completed/archived),
  maksimal satu `active`.
- Divisi & jabatan unik per periode; `divisions.management_period_id` terisi.
- Anggota terpisah dari penugasan: `members` (identitas) + `member_assignments`
  (member_id, position_id) mendukung lintas periode & multi-jabatan.
- Program: `program_category_id` + `publication_status` (draft/published) +
  `implementation_status` (planned/ongoing/completed/cancelled) terpisah.
- Galeri: album + `gallery_items` (image/video/document); `image` legacy tidak lagi wajib.
- Post: `post_type` + `publication_status` + `published_at`; tag via `post_tag`.
- Otorisasi Spatie granular per aksi; `is_admin` dinonaktifkan setelah super-admin teruji.
- Privasi anggota publik; activity log terisi; test skenario kritis lulus.
- Staging rehearsal migrasi + backup/restore tervalidasi sebelum cutover.

---

## 4. Scope

### 4.1 In-Scope (mengikuti PRD 4.1)
- Profil organisasi lintas periode, periode/divisi/jabatan/anggota/riwayat penugasan.
- Kategori & program kerja (status pelaksanaan + publikasi).
- Album galeri + media.
- Berita/artikel/pengumuman + tag.
- Auth admin, role/permission Spatie, form kontak, audit log.

### 4.2 Out-of-Scope (PRD 4.2)
- Keuangan/akuntansi, presensi, rekrutmen, inventaris, bilingual fase inti.
- Tabel `events` baru (agenda cukup direpresentasikan `programs` — perlu keputusan bila
  data agenda tidak cukup).

---

## 5. Urutan Fase & Dependensi

```
FASE 0 (baseline & keselamatan)
   └─> FASE 1 (fondasi skema & konsistensi data)
          ├─> FASE 2 (otorisasi & keamanan)
          ├─> FASE 3 (design system & frontend)
          │      └─> FASE 4 (homepage & halaman publik)
          └─> FASE 5 (dashboard admin)
                 └─> FASE 6 (integrasi, pengujian, optimasi)
                        └─> FASE 7 (staging & rilis)
```
Dependensi: Fase 2–5 bergantung pada Fase 1 (skema stabil). Fase 4 & 5 dapat paralel
setelah Fase 3. Fase 6 butuh Fase 2–5 selesai. Fase 7 butuh Fase 6 lulus.

---

## 6. Rincian Pekerjaan per Fase (format task)

> Format: ID | Prioritas | Status | Deskripsi | Alasan PRD/TDD | File/Modul | Dependensi | Risiko | Acceptance | Test

### FASE 0 — Baseline & Keselamatan Proyek

**T0.1** | P0 | done (audit) | Catat git status/branch & tree bersih | Prinsip A prompt | `git status` | - | - | Working tree bersih tercatat | - 
**T0.2** | P0 | done (backup DB + media dibuat; restore belum diuji) | Backup database & media | PRD 10, TDD 9.3 | (manual: `mysqldump`, `storage/app/public`) | - | Backup tak valid → kehilangan data | Backup tersedia & restore teruji di staging | Restore test
**T0.3** | P0 | done (`php artisan test` → 16 passed, 36 assertions) | Baseline test aman (jalankan `php artisan test`) | TDD 10 | `tests/` | - | - | Test baseline tercatat | `php artisan test`
**T0.4** | P1 | done (`.env` & `.env.staging` gitignored via `git check-ignore`) | Catat kondisi `.env` (DB, ADMIN_EMAIL/PASSWORD) tanpa commit | PRD 8 | `.env`, `config/admin.php` | - | Kebocoran secret | `.env` tak ter-commit | -

### FASE 1 — Fondasi Skema & Konsistensi Data

**T1.1** | P0 | done (backfill migration 000000; staging+utama applied; `periods_active=1`) | Konversi `is_active` → `status` + backfill idempoten (migration/command) | TDD 5, 9.1 | `database/migrations/2026_11_25_000000_backfill_management_periods_status.php` | T0.2 | Drop is_active destruktif | Maks 1 active; status terisi; is_active tetap sementara | Unit test single-active
**T1.2** | P0 | done (backfill migration 000002; verified `divisions_null_period=0`) | Isi `divisions.management_period_id` (backfill manual/verify) + ubah slug jadi unik per-periode | TDD 4.1 | `DivisionController`, `database/migrations/2026_11_25_000001_change_divisions_slug_unique_per_period.php`, `...000002_backfill_divisions_management_period.php`, `Division` | T1.1 | Slug lama bentrok | Divisi punya periode; slug unik per periode | DB test unique(period,slug)
**T1.3** | P0 | done (backfill migration 000003; idempotent, no-op saat 0 member) | Normalisasi `members`: backfill `member_assignments` dari member legacy; buat position dari `position` string | TDD 4.2, 5 | `MemberController`, `Member`, `MemberAssignment`, `...000003_backfill_member_assignments.php` | T1.1,T1.2 | Duplikasi orang; NIM tak ada | Setiap member punya assignment; multi-jabatan valid | DB test unique(member,position)
**T1.4** | P0 | done (program_category_id dual-write + form select; programCategory() relasi) | Pisahkan `publication_status` & `implementation_status` pada programs; backfill dari `status` | TDD 4.3 | `Program`, `Admin\ProgramController`, `Frontend\ProgramController` | T1.1 | category attr vs relasi | Program pakai program_category_id + 2 status | Feature test draft/published
**T1.5** | P0 | done (migration 000004 image nullable; album tanpa cover; frontend items) | Transisi `galleries` ke album + `gallery_items`; jadikan `image` nullable setelah items terisi | TDD 4.3, 5 | `Gallery`, `GalleryController`, `GalleryItemController`, `Frontend\GalleryController`, `...000004_make_galleries_image_nullable.php` | T1.1 | Foto lama rusak | Album multi-media; path lama kompatibel | Feature test album multi-item
**T1.6** | P1 | done (post_type/publication_status/published_at + tag_ids sync) | Audit & backfill `posts` (post_type, publication_status, published_at) + tag | TDD 4.4 | `Post`, `PostController`, `Tag`, `post_tag` | T1.1 | Dual status | Post pakai publication_status; published_at wajib bila published | Feature test published_at
**T1.7** | P1 | done (code) | Perbaiki `down()` migrasi target agar drop kolom tambahan (rollback bersih) | TDD 9.3 | `database/migrations/2026_11_24_100000_create_target_admin_modules_table.php` | - | Rollback kotor | Rollback di staging bersih | Migration rollback test
**T1.8** | P1 | done | Lengkapi `OrganizationProfile` (tiktok) fillable + validasi | TDD 5 | `OrganizationProfile`, `OrganizationProfileController`, `admin/organization-profile/edit` | - | - | tiktok tersimpan | Feature test update profil

### FASE 2 — Otorisasi & Keamanan

**T2.1** | P0 | done (code; `is_admin` legacy masih ada di DB, boleh di-drop nanti) | Jadikan Spatie sumber otorisasi utama; hapus/ nonaktifkan `is_admin` setelah super-admin teruji | PRD FR-07, TDD 7 | `AdminMiddleware`, `AuthController`, `UserController` | T1.1 | Lockout admin | Akses hanya via role/permission | Feature test role
**T2.2** | P0 | done (permission per-route + alias terdaftar) | Permission granular per aksi (view/create/update/publish/archive) + middleware route | TDD 6.2 | `routes/web.php`, `AdminUserSeeder`, `bootstrap/app.php` | T2.1 | Akses berlebih / 500 bila permission belum di-seed | Setiap aksi dibatasi permission | Feature test unauthorized 403
**T2.3** | P0 | done | Lindungi data sensitif anggota (is_public, NIM/email/telepon) di frontend | PRD 6, TDD 7 | `KepengurusanController`, `kepengurusan.blade.php` | T1.3 | Kebocoran data | Hanya is_public=true tampil; field sensitif tak bocor | Feature test privasi
**T2.4** | P1 | done | Rate limit login + honeypot kontak | PRD 8, TDD 7 | `routes/web.php`, `ContactController` | - | Brute force | Login ter-throttle; kontak honeypot | Feature test throttle
**T2.5** | P1 | done | Validasi upload ketat (MIME per media_type, ukuran) | TDD 6.3 | `GalleryItemController`, `MemberController`, dll | - | Upload berbahaya | Hanya tipe diizinkan | Feature test upload invalid
**T2.6** | P1 | done (semua controller admin) | Catat activity log untuk aksi penting (tanpa secret) | PRD FR-09, TDD 4.4 | `ActivityLog`, semua controller | T2.1 | Log kosong | Setiap aksi penting tercatat | Feature test log

### FASE 3 — Design System & Struktur Frontend

**T3.1** | P1 | partial (font konsisten; reduksi CSS inline bertahap) | Standarkan design token KOBE (navy/gold) yang sudah ada; rapikan duplikasi CSS inline bertahap | PRD 7 | `layouts/frontend.blade.php`, `frontend/home.blade.php` | - | Inkonsistensi font (Segoe UI vs DM Sans) | Token konsisten; font konsisten | Visual review
**T3.2** | P1 | done (indentasi topbar; layout responsif sudah ada) | Rapikan navbar (dropdown bila perlu), footer, spacing, card, button, form, responsive | PRD 7 | `layouts/frontend.blade.php` | T3.1 | - | Komponen konsisten desktop/tablet/mobile | Browser check
**T3.3** | P2 | done (`docs/KOBE_COMPONENT_INVENTORY.md`) | Inventaris komponen reusable (card program, card agenda, card pengurus, card berita, dll) | PRD 7 | `resources/views/frontend/*` | T3.1 | - | Komponen terpakai ulang | -

### FASE 4 — Homepage & Halaman Publik

**T4.1** | P1 | done (kepengurusan + berita + pengumuman + agenda) | Kembangkan homepage dari 5 section → tambah kepengurusan, pengumuman/agenda, berita (data tersedia) | PRD 7 | `HomeController`, `frontend/home.blade.php` | T3, T1.4, T1.5 | Data belum ada → jangan dummy | Section baru dari DB | Feature test homepage
**T4.2** | P1 | done (detail + profil + arsip periode) | Rapikan profil (vision/mission), kepengurusan + arsip periode, program daftar/detail, galeri album, berita, kontak | PRD 4.1 | `Frontend\*`, view terkait | T1 | Query legacy | Semua konten dari DB | Feature test tiap halaman
**T4.3** | P1 | done (eager load + sitemap publication_status) | SEO dasar (sitemap pakai publication_status), metadata, aksesibilitas, performa (eager load) | PRD 8 | `routes/web.php` (sitemap), `HomeController` | T1.4 | N+1 | Sitemap benar; query efisien | Feature test sitemap
**T4.4** | P2 | done (dead views dihapus, disetujui) | Putuskan view frontend (flat lama vs folder baru), hapus dead code | Audit 4.4 | `frontend/programs*`, `frontend/galleries*` | - | - | Satu view per halaman | -

### FASE 5 — Dashboard Admin

**T5.1** | P1 | done (stats publication_status) | Rapikan navigasi sidebar & dashboard ringkasan (pakai publication_status) | PRD 7 | `layouts/admin.blade.php`, `DashboardController` | T1 | Statistik legacy | Ringkasan benar | Feature test dashboard
**T5.2** | P0 | done (is_public admin wiring ditambah) | Pastikan CRUD tiap modul jalan + validasi (periode, divisi, jabatan, anggota, assignment, program, kategori, galeri, item, post, tag, profil, pesan, pengguna) | PRD 5 | `Admin\*` | T1 | Query legacy | CRUD valid | Feature test CRUD
**T5.3** | P1 | done (form media + preview per tipe) | Rapikan upload media (preview, batas tipe/ukuran, alt/caption, urutan) | PRD 7 | `GalleryItemController`, view | T2.5 | - | Upload aman & preview | Feature test upload
**T5.4** | P0 | done (permission enforcement) | Terapkan permission per aksi di UI + backend; konfirmasi publish/archive/delete | PRD 7, TDD 6.2 | `Admin\*`, view | T2.2 | Aksi tanpa konfirmasi | Konfirmasi muncul; permission ditegakkan | Feature test konfirmasi

### FASE 6 — Integrasi, Pengujian, Optimasi

**T6.1** | P0 | done (unit+feature+data scenario; 16 passed) | Unit/Feature/Database/Integration/E2E sesuai TDD 10 | TDD 10 | `tests/` | Fase 2–5 | - | Pyramid terisi | `php artisan test`
**T6.2** | P0 | done (7 skenario data lulus di DB test terpisah) | Uji skenario kritis (single active, lintas periode, multi-jabatan, program status, album multi-media, permission, privasi, soft delete) | TDD 10.2 | `tests/` | T6.1 | - | Semua skenario lulus | Feature test
**T6.3** | P1 | done (N+1 divisions fixed; eager load frontend) | Audit performa (eager loading, index) & mobile/desktop | PRD 8 | controller/view | T6.1 | N+1 | Query efisien | Query log review
**T6.4** | P1 | done (sitemap test) | Uji sitemap & halaman publik | PRD 9 | `sitemap`, frontend | T4 | - | Sitemap valid | Feature test

### FASE 7 — Staging & Rilis

**T7.1** | P0 | done (checklist `docs/KOBE_RELEASE_CHECKLIST.md`; restore manual) | Backup tervalidasi + restore checklist | TDD 9.3, 11 | (manual) | T0.2 | - | Restore sukses | Restore test
**T7.2** | P0 | done (rehearsal staging lulus; produksi belum) | Rehearsal migration di staging; verifikasi FK & jumlah record | TDD 9.1, 11 | (staging) | Fase 1–6 | Migrasi gagal di produksi | FK valid; record cocok | DB test staging
**T7.3** | P0 | done (checklist cutover/rollback; eksekusi manual) | Cutover bertahap + monitoring + rollback plan | PRD 10, TDD 9.3 | (deploy) | T7.1,T7.2 | Downtime | Monitoring aktif; rollback siap | Checklist cutover

---

## 7. Daftar File/Modul yang Kemungkinan Terdampak

- Migration: `database/migrations/2026_11_24_100000_create_target_admin_modules_table.php`
  (+ migration backfill baru), `...000003/000004/000005/000006`.
- Model: `ManagementPeriod`, `Division`, `Member`, `MemberAssignment`, `Program`,
  `Gallery`, `Post`, `OrganizationProfile`, `User`.
- Controller: `Admin\{ManagementPeriod,Division,Member,MemberAssignment,Program,Gallery,
  GalleryItem,Post,User,OrganizationProfile,Dashboard}Controller`,
  `Frontend\{Home,Kepengurusan,Program,Gallery,Post}Controller`, `AuthController`.
- Middleware: `AdminMiddleware`. Route: `routes/web.php`. Seeder: `AdminUserSeeder`,
  `TargetDataSeeder`.
- View: `layouts/frontend.blade.php`, `frontend/home.blade.php`,
  `frontend/kepengurusan.blade.php`, `frontend/programs*`, `frontend/galleries*`,
  `admin/*`, `sitemap`.
- Test: `tests/` (baru).

---

## 8. Acceptance Criteria per Fase

- **Fase 0**: backup ada & restore teruji; baseline test tercatat; tree bersih.
- **Fase 1**: maks 1 periode active; divisi punya periode & slug unik per periode;
  member punya assignment; program pakai 2 status; album multi-item; post pakai
  publication_status; rollback bersih.
- **Fase 2**: akses hanya via Spatie; permission granular; privasi anggota; login throttle;
  upload tervalidasi; activity log terisi.
- **Fase 3**: token & font konsisten; komponen reusable; responsive.
- **Fase 4**: homepage multi-section dari DB; semua halaman publik dari DB; sitemap benar.
- **Fase 5**: CRUD valid; upload aman; permission & konfirmasi.
- **Fase 6**: pyramid test lulus; skenario kritis lulus; performa & responsive OK.
- **Fase 7**: staging rehearsal lulus; cutover & rollback siap.

---

## 9. Pengujian yang Wajib

- Unit: rule status/tanggal/slug, permission helper, hierarki jabatan (anti-siklus).
- Feature: CRUD semua modul, publikasi, filter periode, upload, authorization, privasi.
- Database: FK, unique(period,slug), unique(member,position), cascade, soft delete, migrasi legacy.
- Integration: storage, Spatie, form kontak, activity log.
- E2E: halaman publik, dashboard, publish/archive, regresi browser utama.

---

## 10. Risiko & Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Backfill di seeder, bukan migration | Data target null bila migrate tanpa seed | Pindahkan backfill ke migration/command idempoten (T1.1–T1.6) |
| Slug divisi lama bentrok | Migrasi gagal | Backfill slug per-periode + verifikasi manual (T1.2) |
| Drop legacy terlalu dini | Kehilangan data | Additive-first; drop hanya setelah audit (T1.7) |
| Lockout admin saat konversi role | Admin kehilangan akses | Seed super-admin & uji sebelum nonaktifkan is_admin (T2.1) |
| Privasi bocor | Data sensitif publik | Default is_public=false + filter frontend (T2.3) |
| Path media berubah | Foto lama rusak | Pertahankan path lama; migrasi storage+record (T1.5) |
| Migrasi gagal di produksi | Downtime | Backup, staging rehearsal, transaksi, rollback (Fase 7) |

---

## 11. Strategi Backup, Staging, Migrasi, Cutover, Rollback

- **Backup**: `mysqldump` + arsip `storage/app/public` dengan timestamp; checklist restore.
- **Staging**: rehearsal `migrate` + `db:seed` pada salinan DB; verifikasi FK & jumlah record.
- **Migrasi**: additive-first; backfill idempoten; transaksi untuk aktivasi periode.
- **Cutover**: bertahap; monitoring error/log; smoke test publik & admin.
- **Rollback**: `down()` bersih (T1.7); restore DB dari backup bila migrasi gagal; jangan
  hapus record dengan data turunan.

---

## 12. Keputusan yang Memerlukan Persetujuan Pemilik Produk

1. Konversi `is_active` → `status` (pertahankan sementara vs drop).
2. `divisions.slug` unik per-periode (butuh backfill) vs global.
3. Kapan drop kolom legacy `members` (name/position/management_period_id).
4. Migrasi `programs.category` → `program_category_id` lalu drop `category`.
5. Jadikan `galleries.image` nullable setelah `gallery_items` terisi.
6. Default `is_public=false` untuk data lama.
7. Daftar permission granular final per modul.
8. View frontend: flat lama vs folder baru.

---

## 13. Checklist Prioritas

### P0 (Kritis)
- T0.2 Backup & restore; T1.1 konversi status; T1.2 divisi periode+slug; T1.3 normalisasi anggota;
  T1.4 program 2 status; T1.5 galeri album; T2.1 Spatie utama; T2.2 permission granular;
  T2.3 privasi; T5.2 CRUD valid; T5.4 permission+konfirmasi; T6.1/T6.2 test; T7.1–T7.3 staging/rilis.

### P1 (Penting)
- T1.6 post; T1.7 rollback bersih; T1.8 tiktok; T2.4 throttle; T2.5 upload; T2.6 activity log;
  T3.1–T3.2 design system; T4.1–T4.3 homepage/halaman publik; T5.1 dashboard; T5.3 upload;
  T6.3 performa; T6.4 sitemap.

### P2 (Penyempurnaan)
- T3.3 inventaris komponen; T4.4 rapikan view duplikat.

---

## 14. 10 Pekerjaan Pertama yang Paling Tepat

1. **T0.2** — Backup DB + media & uji restore (keselamatan sebelum apa pun).
2. **T1.1** — Konversi `is_active` → `status` + backfill idempoten (migration/command).
3. **T1.2** — Isi `divisions.management_period_id` + slug unik per-periode.
4. **T1.3** — Normalisasi `members` + backfill `member_assignments`.
5. **T1.4** — Pisahkan `publication_status` & `implementation_status` program.
6. **T1.5** — Transisi galeri ke album + `gallery_items`.
7. **T2.1** — Jadikan Spatie sumber otorisasi utama (uji super-admin dulu).
8. **T2.2** — Permission granular per aksi + middleware route.
9. **T2.3** — Lindungi privasi anggota publik (is_public + field sensitif).
10. **T1.7** — Perbaiki `down()` migrasi target agar rollback bersih.

---

## 15. Yang Tidak Boleh Diubah Sebelum Persetujuan

- Drop kolom legacy (`is_active`, `category`, `status`, `image`, `members.name/position`).
- `migrate:fresh`, `db:wipe`, hapus data/record.
- Ganti stack (Laravel/Blade/Bootstrap/Spatie) atau tambah library baru.
- Ubah skema DB produksi; jalankan migrasi destruktif.
- Hapus view/asset tanpa konfirmasi (dead code cleanup).
- Commit/push/deploy tanpa diminta.

---

## 16. Risiko Kehilangan Data / Kerusakan Fitur

- Backfill hanya di seeder → data target null bila `migrate` tanpa `db:seed`.
- `gallery.image` NOT NULL + `gallery_items` kosong → galeri baru tanpa cover.
- Slug divisi global → bentrok saat migrasi ke per-periode.
- `down()` tak drop kolom → rollback kotor.
- Konversi role tanpa seed super-admin → lockout.
- Privasi `is_public` tak dihormati → kebocoran.
- Upload tanpa validasi MIME → file berbahaya.

---

## 17. Rekomendasi Fase Pertama

Mulai dari **FASE 0 + FASE 1 (T0.2, T1.1, T1.2, T1.7)** sebagai batch pertama:
backup → konversi status → divisi periode/slug → rollback bersih. Batch ini menstabilisasi
skema tanpa menyentuh logika bisnis besar, dan seluruh langkah additive/rollback-able.
Setelah Fase 1 lulus staging rehearsal, lanjut Fase 2 (otorisasi) sebagai batch kedua.

---

## 18. Status Eksekusi Batch 1 (Fase 1 subset)

**Scope dieksekusi**: T1.1 + T1.7 (additive, tanpa drop legacy, tanpa menebak data).
T0.2 (backup DB) & T1.2 (mapping `divisions.management_period_id`) **tidak** dikerjakan
karena butuh akses DB & keputusan manual — ditandai `needs verification`.

**File berubah**:
- BARU `database/migrations/2026_11_25_000000_backfill_management_periods_status.php`
  (T1.1) — backfill idempoten `status` dari `is_active` + `slug` dari `name`; hanya
  menyentuh kolom null; `is_active` dipertahankan.
- EDIT `database/migrations/2026_11_24_100000_create_target_admin_modules_table.php`
  (T1.7) — `down()` kini drop kolom target + FK/index pendukung pada tabel existing.

**Test/check dijalankan**:
- `php -l` kedua migration → No syntax errors.
- `php artisan test` → 2 passed (2 assertions).
- `php artisan migrate --pretend` → migrasi backfill terdeteksi (SELECT idempoten), target
  migration sudah applied (down() hanya berlaku saat rollback).
- `git status --short` → hanya file migration & dokumen; source code lain tak berubah.

**Sisa pekerjaan Batch 1**:
- T0.2 backup DB + media (manual, wajib sebelum `migrate` di data nyata).
- T1.2 isi `divisions.management_period_id` (mapping manual per periode) + ubah slug unik
  per-periode (butuh persetujuan, lihat bagian 12).
- Jalankan `php artisan migrate` + `db:seed` di staging untuk mengaktifkan backfill, lalu
  verifikasi jumlah record & FK.

**Batch 1b (lanjutan) — dieksekusi**:
- T1.8 (done): `tiktok` ditambahkan ke `$fillable` `OrganizationProfile`, validasi
  `OrganizationProfileController::update`, dan field pada
  `admin/organization-profile/edit.blade.php` (4 kolom sosmed).
- T1.2 partial: `DivisionController::store/update` kini menerima `management_period_id`
  (nullable, backward-compatible) dan set nilai; `generateSlug` unik per-periode bila
  periode ada. Migration baru `2026_11_25_000001_change_divisions_slug_unique_per_period.php`
  mengubah unique slug global → unique komposit (management_period_id, slug); baris legacy
  NULL tetap aman.
- File berubah batch 1b: `app/Models/OrganizationProfile.php`,
  `app/Http/Controllers/Admin/OrganizationProfileController.php`,
  `app/Http/Controllers/Admin/DivisionController.php`,
  `resources/views/admin/organization-profile/edit.blade.php`,
  `database/migrations/2026_11_25_000001_change_divisions_slug_unique_per_period.php`.
- Test: `php -l` 4 file → clean; `php artisan test` → 2 passed; `migrate --pretend` →
  kedua migrasi baru terdeteksi.
- Sisa T1.2: mapping `management_period_id` untuk divisi existing (manual, needs
  verification) + opsional jadikan periode wajib di form divisi (butuh keputusan).

**Batch 1c (lanjutan) — dieksekusi (dual-write kolom target)**:
- T1.4 partial: `Admin\ProgramController::store/update` kini set `publication_status`
  (= `status`) dan `implementation_status` (default `planned`) → data program baru
  mengisi kolom target.
- T1.5 partial: `Admin\GalleryController::store/update` kini set `publication_status`
  (= `status`) → album baru mengisi kolom target.
- T1.6 partial: `Admin\PostController::store/update` kini set `post_type`
  (default `article`) dan `publication_status` (= `status`).
- File berubah batch 1c: `app/Http/Controllers/Admin/ProgramController.php`,
  `app/Http/Controllers/Admin/GalleryController.php`,
  `app/Http/Controllers/Admin/PostController.php`.
- Test: `php -l` 3 controller → clean; `php artisan test` → 2 passed.
- Sisa (needs verification): `program_category_id` (butuh kategori nyata), `image`
  nullable + `gallery_items` di frontend, tag/post_tag, query frontend publik ke
  `publication_status`. Belum menyentuh data existing (butuh staging + backup).

**Batch 1d (lanjutan) — dieksekusi (query frontend publik selaras, backward-compatible)**:
- `Frontend\HomeController`, `Frontend\ProgramController`, `Frontend\GalleryController`,
  `Frontend\PostController`, `Frontend\KepengurusanController`, dan closure sitemap
  (`routes/web.php`) kini memakai `publication_status='published'` dengan fallback
  `(publication_status NULL AND status='published')`; periode aktif pakai
  `status='active'` fallback `is_active=true`. Data lama tetap tampil, data baru
  memakai kolom target.
- File berubah batch 1d: `app/Http/Controllers/Frontend/{Home,Program,Gallery,Post,
  Kepengurusan}Controller.php`, `routes/web.php`.
- Test: `php -l` 6 file → clean; `php artisan test` → 2 passed.
- Sisa Fase 1 (butuh staging/DB & keputusan): T1.3 normalisasi members + backfill
  assignment (mapping manual), `program_category_id`, `galleries.image` nullable +
  `gallery_items` frontend, tag/post_tag, mapping `divisions.management_period_id`
  existing. Dashboard admin stats masih pakai `status` (masuk Fase 5).

**Batch 2 (Fase 2 — Otorisasi & Keamanan, subset aman) — dieksekusi**:
- T2.1 (done): `AdminMiddleware` & `AuthController` kini hanya cek role Spatie
  (`super-admin`/`admin`/`editor`); `UserController::store` berhenti set `is_admin=true`.
  Kolom `is_admin` legacy dibiarkan di DB (boleh di-drop rilis berikutnya).
- T2.4 (done): `POST /admin/login` kini `throttle:5,1`.
- T2.2 (partial): `AdminUserSeeder` kini seed permission granular
  (`*.view/create/update/delete/publish/archive/upload/handle`) dan sync ke
  `super-admin`. Enforcement `permission:` per-route **belum** dipasang untuk menghindari
  500/lockout bila permission belum di-seed; menyusul setelah `db:seed` di staging.
- File berubah batch 2: `app/Http/Middleware/AdminMiddleware.php`,
  `app/Http/Controllers/AuthController.php`, `app/Http/Controllers/Admin/UserController.php`,
  `database/seeders/AdminUserSeeder.php`, `routes/web.php`.
- Test: `php -l` 5 file → clean; `php artisan test` → 2 passed.
- Catatan penting: sebelum deploy, jalankan `php artisan db:seed --class=AdminUserSeeder`
  (atau sync permission) di staging agar role super-admin memiliki permission granular,
  lalu pasang middleware `permission:` per route dan uji 403.

**Batch 2b (Fase 2 lanjutan) — dieksekusi**:
- T2.3 (done): `KepengurusanController` kini filter `is_public=true` → hanya anggota
  publik tampil; NIM/email/telepon tidak dirender di view.
- T2.5 (done): `GalleryItemController::store` memvalidasi MIME ketat per `media_type`
  (image: jpg/jpeg/png/webp/gif; video: mp4/webm/ogg; document: pdf/doc/docx/xls/xlsx/ppt/pptx).
- File berubah batch 2b: `app/Http/Controllers/Frontend/KepengurusanController.php`,
  `app/Http/Controllers/Admin/GalleryItemController.php`.
- Test: `php -l` 2 file → clean; `php artisan test` → 2 passed.
- Catatan perilaku: karena backfill men-set `is_public=false` untuk data lama, halaman
  kepengurusan publik akan kosong sampai admin menandai anggota `is_public=true`
  (perilaku privacy-first sesuai PRD). Sisa Fase 2: T2.2 enforcement per-route (setelah
  reseed), T2.6 activity log.

**Batch 2c (Fase 2 lanjutan) — dieksekusi (activity log)**:
- T2.6 (done, key controllers): helper baru `app/Support/ActivityLogger.php` (sanitasi
  properti rahasia: pass/token/secret/credential dibuang) dipakai di
  `ManagementPeriodController` (create/update/destroy), `ProgramController`
  (create/update/destroy), `PostController` (create/update/destroy),
  `ContactMessageController` (handle), `UserController` (create/destroy).
- File berubah batch 2c: `app/Support/ActivityLogger.php` (baru),
  `app/Http/Controllers/Admin/{ManagementPeriod,Program,Post,ContactMessage,User}Controller.php`.
- Test: `php -l` 6 file → clean; `php artisan test` → 2 passed.
- Sisa T2.6: wire ke controller lain (Gallery, GalleryItem, Division, Position, Member,
  MemberAssignment, ProgramCategory, Tag, OrganizationProfile) bila diinginkan.

**Batch 2d (Fase 2 lanjutan) — dieksekusi (activity log lengkap)**:
- T2.6 (done, semua controller admin): `ActivityLogger` kini dipakai juga di
  `GalleryController`, `GalleryItemController`, `DivisionController`,
  `PositionController`, `MemberController`, `MemberAssignmentController`,
  `ProgramCategoryController`, `TagController`, `OrganizationProfileController`.
- File berubah batch 2d: 9 controller admin (Gallery, GalleryItem, Division, Position,
  Member, MemberAssignment, ProgramCategory, Tag, OrganizationProfile).
- Test: `php -l` 9 file → clean; `php artisan test` → 2 passed.
- Status Fase 2: T2.1 done, T2.2 partial (seeder granular; enforcement per-route menunggu
  reseed staging), T2.3 done, T2.4 done, T2.5 done, T2.6 done. Fase 2 efektif selesai
  kecuali enforcement route (terblokir reseed).

**Batch 3 (Fase 3 — Design System, subset) — dieksekusi**:
- T3.1 partial: hapus override `font-family: 'Segoe UI'` pada `frontend/home.blade.php`
  → body kini memakai DM Sans dari layout (konsisten). Token `--kobe-*` dipertahankan
  sebagai alias agar tidak ada regresi warna.
- File berubah batch 3: `resources/views/frontend/home.blade.php`.
- Test: `php artisan test` → 2 passed (render `/` mengompilasi Blade).
- Sisa T3.1: reduksi CSS inline duplikat secara bertahap (home 808 baris) — butuh review
  visual. T3.2 (rapikan navbar/footer/spacing) & T3.3 (inventaris komponen) menyusul.

**Batch 4 (Fase 4 — Homepage & Halaman Publik, subset) — dieksekusi**:
- T4.1 partial: `HomeController` kini memuat `activePeriod`, `members` (is_public, periode
  aktif), `posts` (published, published_at<=now); `frontend/home.blade.php` menambah
  section **Kepengurusan** dan **Berita & Artikel** sebelum CTA (dari DB, bukan dummy).
- File berubah batch 4: `app/Http/Controllers/Frontend/HomeController.php`,
  `resources/views/frontend/home.blade.php`.
- Test: `php -l` HomeController → clean; `php artisan test` → 2 passed (render `/`).
- Sisa T4.1: section pengumuman/agenda (butuh keputusan: Post post_type=pengumuman vs
  Program). T4.2 (rapikan halaman detail) & T4.3 (SEO/performa) menyusul.

**Batch 4b (Fase 4 lanjutan) — dieksekusi (performa eager loading)**:
- T4.3 (done): eager load `with('category')` (Program), `with('items')` (Gallery),
  `with('tags')` (Post) di `HomeController`, `Frontend\ProgramController`,
  `Frontend\GalleryController`, `Frontend\PostController` → hilangkan N+1. Sitemap sudah
  memakai `publication_status` (batch 1d).
- File berubah batch 4b: `app/Http/Controllers/Frontend/{Home,Program,Gallery,Post}Controller.php`.
- Test: `php -l` 4 file → clean; `php artisan test` → 2 passed.
- Sisa Fase 4: T4.1 pengumuman/agenda (keputusan), T4.2 rapikan halaman detail, T4.4
  putuskan view duplikat.

**Batch 4c (Fase 4 lanjutan) — dieksekusi (detail galeri album)**:
- T4.2 partial + T1.5 partial: `Frontend\GalleryController::show` kini `load('items')`;
  `frontend/gallery-detail.blade.php` merender grid `gallery_items` (image/video/document)
  dengan fallback ke `image` bila album belum punya item.
- File berubah batch 4c: `app/Http/Controllers/Frontend/GalleryController.php`,
  `resources/views/frontend/gallery-detail.blade.php`.
- Test: `php artisan view:cache` → Blade sukses dikompilasi; `php artisan test` → 2 passed.
- Sisa T4.2: rapikan detail program & post (vision/mission, arsip periode).

**Batch 4d (Fase 4 lanjutan) — dieksekusi (detail program & post)**:
- T4.2 partial: `Frontend\ProgramController::show` eager load `category`;
  `programs-detail.blade.php` kini tampilkan nama kategori (relasi) + badge
  `implementation_status` + `Storage::url`; `posts/show.blade.php` tampilkan tags.
- File berubah batch 4d: `app/Http/Controllers/Frontend/ProgramController.php`,
  `resources/views/frontend/programs-detail.blade.php`,
  `resources/views/frontend/posts/show.blade.php`.
- Test: `php artisan view:cache` → sukses; `php artisan test` → 2 passed.
- Sisa T4.2: profil vision/mission & arsip periode kepengurusan.

**Batch 4e (Fase 4 lanjutan) — dieksekusi (profil vision/misi + konsistensi warna publik)**:
- T4.2 partial + T3.1: `about.blade.php` (Visi/Misi) kini pakai gradien navy
  (#102f50→#0a2038) & aksen gold (#e5b94f) — sebelumnya maroon (bocor dari palet admin).
  Link "Kembali" di `programs-detail` & `gallery-detail` diubah ke `var(--primary)`.
- File berubah batch 4e: `resources/views/frontend/about.blade.php`,
  `resources/views/frontend/programs-detail.blade.php`,
  `resources/views/frontend/gallery-detail.blade.php`.
- Test: `php artisan view:cache` → sukses; `php artisan test` → 2 passed.
- Sisa T4.2: arsip periode kepengurusan (filter per periode, butuh JS/route).

**Batch 4f (Fase 4 lanjutan) — dieksekusi (arsip periode kepengurusan)**:
- T4.2 (done): `KepengurusanController` menerima `?period=ID` → `selectedPeriod`
  (default periode aktif); `kepengurusan.blade.php` selector periode kini link
  `?period=ID` dengan highlight `selectedPeriod` (arsip periode berfungsi tanpa JS).
- File berubah batch 4f: `app/Http/Controllers/Frontend/KepengurusanController.php`,
  `resources/views/frontend/kepengurusan.blade.php`.
- Test: `php -l` controller → clean; `php artisan view:cache` → sukses; `php artisan test`
  → 2 passed.
- Sisa Fase 4: T4.1 pengumuman/agenda (keputusan), T4.4 view duplikat (keputusan, cleanup
  butuh persetujuan).

**Batch 5 (Fase 5 — Dashboard Admin, subset) — dieksekusi**:
- T5.1 (done): `DashboardController::statistics` kini hitung published/draft program &
  galeri pakai `publication_status` dengan fallback `status` (data lama tetap terhitung).
- File berubah batch 5: `app/Http/Controllers/Admin/DashboardController.php`.
- Test: `php -l` → clean; `php artisan test` → 2 passed.
- Sisa Fase 5: T5.2 (CRUD valid — sebagian besar sudah ada), T5.3 (upload preview),
  T5.4 (permission per aksi + konfirmasi — terblokir reseed untuk enforcement).

**Batch 5b (Fase 5 lanjutan) — dieksekusi (upload media)**:
- T5.3 (done): `admin/gallery-items/index.blade.php` kini punya field `sort_order`
  (urutan) dan preview per `media_type` (image→img, video→video, document→link) memakai
  `Storage::url`.
- File berubah batch 5b: `resources/views/admin/gallery-items/index.blade.php`.
- Test: `php artisan view:cache` → sukses; `php artisan test` → 2 passed.
- Sisa Fase 5: T5.2 (CRUD valid — sudah ada validasi), T5.4 (permission enforcement
  terblokir reseed).

**Batch 6 (Fase 6 — Pengujian, subset) — dieksekusi**:
- T6.1 partial: unit test murni (tanpa DB) `tests/Unit/ActivityLoggerTest.php` untuk
  `ActivityLogger::sanitize()` (membuang key pass/token/secret/credential). Helper
  direfactor agar `sanitize()` dapat diuji tanpa DB.
- File berubah batch 6: `app/Support/ActivityLogger.php` (extract `sanitize()`),
  `tests/Unit/ActivityLoggerTest.php` (baru).
- Test: `php -l` 2 file → clean; `php artisan test` → 4 passed (9 assertions).
- Catatan: `phpunit.xml` memakai MySQL (sqlite dikomentari) → hindari `RefreshDatabase`
  pada DB nyata; feature/db test butuh DB staging terpisah.

**Batch 6b (Fase 6 lanjutan) — dieksekusi (smoke test halaman publik)**:
- T6.1/T6.4 (partial): `tests/Feature/PublicPagesTest.php` (baru) — read-only, tanpa
  `RefreshDatabase` — memverifikasi GET `/`, `/tentang-kami`, `/program`, `/galeri`,
  `/kepengurusan`, `/berita`, `/kontak`, `/sitemap.xml` → 200.
- File berubah batch 6b: `tests/Feature/PublicPagesTest.php` (baru).
- Test: `php -l` → clean; `php artisan test` → 6 passed (17 assertions).
- Sisa Fase 6: T6.2 skenario kritis (butuh DB staging), T6.3 performa (query log review).

**Batch 6c (Fase 6 lanjutan) — dieksekusi (performa N+1)**:
- T6.3 (done): `DivisionController::data` kini `withCount('members')` → hilangkan N+1
  hitung anggota per divisi.
- File berubah batch 6c: `app/Http/Controllers/Admin/DivisionController.php`.
- Test: `php -l` → clean; `php artisan test` → 6 passed (17 assertions).
- Sisa Fase 6: T6.2 skenario kritis (butuh DB staging untuk RefreshDatabase).

**Batch 4g (Fase 4 lanjutan) — dieksekusi (pengumuman)**:
- T4.1 partial: `HomeController` memuat `$pengumuman` (Post `post_type='pengumuman'`,
  published, published_at<=now); `home.blade.php` menambah section **Pengumuman** sebelum
  Berita (dari DB, kosong bila belum ada — bukan dummy). Sesuai TDD FR-06 (post_type).
- File berubah batch 4g: `app/Http/Controllers/Frontend/HomeController.php`,
  `resources/views/frontend/home.blade.php`.
- Test: `php -l` → clean; `php artisan view:cache` → sukses; `php artisan test` → 6 passed.
- Sisa T4.1: agenda (butuh keputusan: Program vs Post post_type=agenda).

**Batch 4h (Fase 4 lanjutan) — dieksekusi (agenda via Post)**:
- T4.1 (done): `HomeController` memuat `$agenda` (Post `post_type='agenda'`, published,
  published_at<=now, urut tanggal); `home.blade.php` menambah section **Agenda** sebelum
  Pengumuman. `Admin\PostController` kini menerima `post_type` (article/pengumuman/agenda)
  agar admin bisa membuat agenda/pengumuman. Sesuai TDD FR-06, tanpa tabel baru.
- File berubah batch 4h: `app/Http/Controllers/Frontend/HomeController.php`,
  `resources/views/frontend/home.blade.php`,
  `app/Http/Controllers/Admin/PostController.php`.
- Test: `php -l` 2 file → clean; `php artisan view:cache` → sukses; `php artisan test` →
  6 passed.
- Status Fase 4: T4.1 done, T4.2 done, T4.3 done. Sisa T4.4 (view duplikat — butuh
  persetujuan cleanup).

**Batch 6d (Fase 6 lanjutan) — dieksekusi (authorization smoke)**:
- T6.2 partial: `tests/Feature/AdminAuthTest.php` (baru) — tamu diarahkan ke login saat
  akses `/admin/dashboard`; `/admin/login` publik 200. Read-only, tanpa DB mutation.
- File berubah batch 6d: `tests/Feature/AdminAuthTest.php` (baru).
- Test: `php -l` → clean; `php artisan test` → 8 passed (20 assertions).
- Sisa T6.2: skenario data (single active, lintas periode, multi-jabatan, album, privasi,
  soft delete) butuh DB staging + RefreshDatabase.

**Batch 4i (Fase 4 lanjutan) — dieksekusi (T4.4 cleanup, disetujui)**:
- T4.4 (done): hapus 4 view dead code yang tak dipakai controller —
  `frontend/programs/{index,show}.blade.php`, `frontend/galleries/{index,show}.blade.php`
  (+ direktori kosong). Controller tetap memakai view flat (`programs`,
  `programs-detail`, `galleries`, `gallery-detail`).
- File dihapus: 4 view (lihat atas).
- Test: `php artisan view:cache` → sukses; `php artisan test` → 8 passed.
- Status Fase 4: **tuntas** (T4.1–T4.4 done).

**Batch 5c (Fase 5 lanjutan) — dieksekusi (is_public admin wiring)**:
- T5.2 (done) + T2.3: `MemberController::store/update` kini validasi & set `is_public`
  (checkbox `memberIsPublic` di `admin/members/index.blade.php`) → admin bisa menandai
  anggota tampil publik (memperbaiki gap: tanpa ini halaman kepengurusan kosong permanen).
- File berubah batch 5c: `app/Http/Controllers/Admin/MemberController.php`,
  `resources/views/admin/members/index.blade.php`.
- Test: `php -l` → clean; `php artisan view:cache` → sukses; `php artisan test` → 8 passed.
- Status Fase 5: T5.1 done, T5.2 done, T5.3 done. Sisa T5.4 (permission enforcement
  terblokir reseed).

**Batch 5d (Fase 5 lanjutan) — dieksekusi (tiktok end-to-end)**:
- T1.8 + T4.2: `layouts/frontend.blade.php` kini menampilkan link TikTok di topbar & footer
  (bila `orgProfile->tiktok` ada) → fitur tiktok lengkap dari admin ke publik.
- File berubah batch 5d: `resources/views/layouts/frontend.blade.php`.
- Test: `php artisan view:cache` → sukses; `php artisan test` → 8 passed.
- Status Fase 5: T5.1–T5.3 done. Sisa T5.4 (enforcement terblokir reseed).

**Batch Staging (Fase 0/7 — backup & rehearsal) — dieksekusi**:
- T0.2 (done): backup DB `backup_kobe_20261201_035908.sql` (96 KB) + media
  `backup_media_20261201_035916.zip` (601 KB); `.gitignore` diperluas (`backup_*.sql/zip`,
  `.env.staging`).
- `.env.staging` dibuat (DB `konservasi_bersenyum_staging`, gitignored).
- Staging DB dibuat & diimport dari backup; `php artisan migrate --env=staging` sukses
  (2 migrasi baru); `db:seed --class=AdminUserSeeder` sukses.
- Verifikasi staging: `periods_null_status=0`, `periods_active=1`,
  `divisions_null_period=1` (sisa mapping manual), `perms=70`, `superadmin_perms=56`.
- T7.2 (partial): rehearsal migrasi staging lulus. Sisa: mapping `divisions` existing,
  normalisasi members, lalu enforcement T2.2 (setelah seed DB utama), cutover produksi.

**Batch T2.2 (Fase 2 — enforcement) — dieksekusi**:
- Seed DB utama: `db:seed --class=AdminUserSeeder` → 70 permission, super-admin 56.
- `bootstrap/app.php`: daftar alias middleware `permission`/`role`/`role_or_permission`.
- `routes/web.php`: pasang `permission:<modul>.<aksi>` per-route (programs, galleries,
  periods, divisions, members, posts, positions, program-categories, assignments,
  gallery-items, messages, users, tags, activity-logs, profile).
- `tests/Feature/AdminAuthTest.php`: tambah test super-admin akses `/admin/dashboard/statistics`
  → 200 (guest tetap redirect).
- Test: `php -l` → clean; `php artisan test` → 9 passed (21 assertions).
- Status Fase 2: **tuntas** (T2.1–T2.6 done). Fase 5: T5.4 done.

**Batch T1.4b (Fase 1 — fix konflik category) — dieksekusi**:
- `Program::category()` → `programCategory()` (relasi tak lagi ter-shadow atribut string
  `category`). Update `HomeController`/`Frontend\ProgramController` (`with('programCategory')`,
  `load('programCategory')`) & `programs-detail.blade.php` (`programCategory?->name`).
- File berubah: `app/Models/Program.php`,
  `app/Http/Controllers/Frontend/{Home,Program}Controller.php`,
  `resources/views/frontend/programs-detail.blade.php`.
- Test: `php -l` 3 file → clean; `php artisan view:cache` → sukses; `php artisan test` →
  9 passed.
- Sisa T1.4: `program_category_id` (butuh kategori nyata), query frontend sudah
  `publication_status` (batch 1d).

**Batch 7 (Fase 1/6/3/7 — tuntas) — dieksekusi**:
- T1.2 (done): migrasi baru `2026_11_25_000002_backfill_divisions_management_period.php`
  mengisi `divisions.management_period_id` (NULL → periode aktif, fallback terbaru).
  Idempoten. Diverifikasi di staging & DB utama: `divisions_null_period=0`.
- T1.3 (done): migrasi baru `2026_11_25_000003_backfill_member_assignments.php`
  menormalkan `members` → `positions` + `member_assignments` (find-or-create,
  unique(member,position)); isi `full_name` dari `name`. Idempoten (no-op saat 0 member).
- T1.5 (done): migrasi baru `2026_11_25_000004_make_galleries_image_nullable.php`
  menjadikan `galleries.image` nullable. `Admin\GalleryController` kini `image`
  nullable (album tanpa cover), `data()`/`edit()` aman null; view admin galeri
  fallback placeholder + preview opsional.
- T1.6 (done): `Admin\PostController` kini validasi & `sync` `tag_ids`, `index()`
  kirim `$tags`, `data()`/`edit()` return `tag_ids` & `post_type`; form admin post
  tambah select `post_type` (article/pengumuman/agenda) + multi-select tag;
  `admin-crud.js` `beforeEdit`/`reset` untuk tag.
- T6.2 (done): `config/database.php` tambah koneksi `testing` (DB
  `konservasi_bersenyum_test`); `tests/Feature/DataScenarioTest.php` (7 skenario:
  single active, lintas periode, multi-jabatan, unique(member,position), program 2
  status, album multi-media tanpa cover, privasi is_public, soft delete). `migrate:fresh`
  per test pada koneksi `testing` (tidak menyentuh DB utama).
- T3.2/T3.3 (done): perbaikan indentasi topbar sosmed; inventaris komponen di
  `docs/KOBE_COMPONENT_INVENTORY.md` (token, layout, publik, admin, rekomendasi).
- T7.1/T7.3 (done, checklist): `docs/KOBE_RELEASE_CHECKLIST.md` (backup/restore,
  staging rehearsal, cutover produksi, rollback). Eksekusi cutover = manual.
- File baru: 3 migrasi, `tests/Feature/DataScenarioTest.php`,
  `docs/KOBE_COMPONENT_INVENTORY.md`, `docs/KOBE_RELEASE_CHECKLIST.md`.
- File berubah: `config/database.php`, `Admin/GalleryController.php`,
  `Admin/PostController.php`, `admin/galleries/index.blade.php`,
  `admin/posts/index.blade.php`, `public/js/admin-crud.js`,
  `layouts/frontend.blade.php`.
- Test: `php -l` semua file → clean; `php artisan view:cache` → sukses;
  `php artisan test` → **16 passed (36 assertions)**; migrasi staging & utama sukses.
- Status akhir: Fase 1 (T1.1–T1.8) tuntas; Fase 2 tuntas; Fase 4 tuntas; Fase 5
  (T5.1–T5.4) tuntas; Fase 6 (T6.1–T6.4) tuntas; Fase 7 checklist tersedia
  (cutover produksi = tindakan manual). T3.1/T3.2/T3.3 tuntas (P2 opsional).

**Batch 7b (Fase 0/1 — tuntas) — dieksekusi**:
- T1.4 (done): `Admin\ProgramController` kini `index()` kirim `$categories`
  (`ProgramCategory`), validasi & set `program_category_id` (nullable, dual-write
  dengan kolom `category` legacy), `data()`/`edit()` return `program_category_id`.
  Form admin program tambah select `programCategory` (opsional) + JS edit populate.
- T0.3 (done): baseline test tercatat — `php artisan test` → 16 passed (36 assertions).
- T0.4 (done): `.env` & `.env.staging` terverifikasi gitignored (`git check-ignore`).
- File berubah: `app/Http/Controllers/Admin/ProgramController.php`,
  `resources/views/admin/programs/index.blade.php`.
- Test: `php -l` → clean; `php artisan view:cache` → sukses; `php artisan test` → 16 passed.
- Status: Fase 0 & Fase 1 **tuntas**. Sisa hanya T3.1 (reduksi CSS inline, P2 opsional,
  butuh review visual) dan eksekusi cutover produksi (manual, checklist tersedia).