# KOBE Release Checklist

Dokumen: KOBE-REL-001
Versi: 1.0
Tanggal: 30 November 2026
Sumber: `docs/KOBE_IMPLEMENTATION_PLAN.md` (T7.1, T7.2, T7.3), TDD 9.3 & 11

---

## 1. Backup & Restore (T7.1)

### Backup
- [x] DB: `backup_kobe_20261201_035908.sql` (mysqldump, 96 KB)
- [x] Media: `backup_media_20261201_035916.zip` (storage/app/public, 601 KB)
- [x] `.gitignore` diperluas (`backup_*.sql`, `backup_*.zip`, `.env.staging`)

### Restore (uji di staging)
1. Buat DB kosong: `CREATE DATABASE restore_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`
2. Import: `mysql -u root restore_test < backup_kobe_<ts>.sql`
3. Verifikasi jumlah record inti (periods, divisions, members, programs, galleries, posts).
4. Ekstrak media: `unzip backup_media_<ts>.zip -d storage/app/public`
5. Smoke test: `php artisan migrate --status` (harus semua Ran), buka halaman publik.
6. [ ] Restore teruji (butuh eksekusi manual di staging produksi).

---

## 2. Staging Rehearsal (T7.2)

- [x] DB staging `konservasi_bersenyum_staging` dibuat dari backup.
- [x] `php artisan migrate --env=staging` sukses (5 migrasi baru).
- [x] `db:seed --class=AdminUserSeeder` sukses (70 permission, super-admin 56).
- [x] Verifikasi: `periods_null_status=0`, `periods_active=1`, `divisions_null_period=0`,
  `galleries.image` nullable.
- [x] `php artisan test` → 16 passed (36 assertions), termasuk 7 skenario data (DB test terpisah).

---

## 3. Cutover Produksi (T7.3)

### Pra-cutover
- [ ] Backup DB + media terbaru (timestamp).
- [ ] Pastikan maintenance mode: `php artisan down --render="errors::503"`.
- [ ] Deploy kode terbaru (git pull / artifact).
- [ ] `composer install --no-dev --optimize-autoloader`.
- [ ] `php artisan migrate --force` (additive, idempoten).
- [ ] `php artisan db:seed --class=AdminUserSeeder` (sync permission).
- [ ] `php artisan config:cache && route:cache && view:cache`.

### Verifikasi
- [ ] Smoke test publik: `/`, `/tentang-kami`, `/program`, `/galeri`, `/kepengurusan`, `/berita`, `/kontak`, `/sitemap.xml`.
- [ ] Smoke test admin: login super-admin, akses tiap modul (permission enforcement).
- [ ] Cek activity log terisi.
- [ ] `php artisan up`.

### Rollback
- [ ] Bila migrasi gagal: `php artisan migrate:rollback` (down() bersih, T1.7).
- [ ] Bila data korup: restore DB dari backup pra-cutover.
- [ ] Jangan hapus record dengan data turunan; verifikasi FK.
- [ ] Monitoring: `storage/logs/laravel.log`, error rate, uptime.

---

## 4. Catatan
- Tidak ada `migrate:fresh`/`db:wipe` di produksi.
- Kolom legacy (`is_active`, `category`, `status`, `image`, `members.name/position`)
  dipertahankan (additive-first); drop hanya setelah persetujuan & audit.