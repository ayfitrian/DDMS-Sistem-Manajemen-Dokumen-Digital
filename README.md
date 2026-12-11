# DDMS — Digital Document Management System

**DDMS (Digital Document Management System)** adalah aplikasi web manajemen dokumen dan arsip digital berbasis **Laravel 12**, **Livewire 3**, **Tailwind CSS v4**, dan **MySQL**. Proyek ini dikembangkan sebagai proyek portofolio independen yang terinspirasi dari kebutuhan digitalisasi administrasi perkantoran, *document management*, *records management*, dan *administrative operations*.

> **Catatan Konteks:** Seluruh data demonstrasi pada repositori ini bersifat fiktif untuk keperluan portofolio dan demonstrasi, serta tidak merepresentasikan sistem resmi instansi mana pun. Status *Review* dan *Approved* merupakan pencatatan status operasional administrasi dokumen, bukan sistem persetujuan berjenjang (*multi-level approval*) atau tanda tangan elektronik tersertifikasi.

---

## Tujuan Aplikasi

- Memusatkan penyimpanan dokumen administrasi digital (PDF) dalam satu sistem terstruktur.
- Menyediakan pengelompokan dokumen berdasarkan kategori, metadata lengkap, dan nomor dokumen unik.
- Menjaga riwayat perubahan berkas melalui *document versioning* tanpa menimpa versi terdahulu.
- Melindungi dokumen sensitif menggunakan penyimpanan privat (*private storage*) dan pemeriksaan otorisasi di backend.
- Mencatat jejak aktivitas penting pengguna secara terpusat (*activity log / audit trail*).

---

## Teknologi yang Digunakan

| Lapisan | Teknologi | Versi / Catatan |
|---|---|---|
| Backend | PHP & Laravel | PHP 8.3, Laravel Framework `v12.77.0` (`^12.0`) |
| Frontend & Interaktivitas | Laravel Blade, Livewire | Livewire `v3.8.14` (`3.*`) |
| Styling & Build | Tailwind CSS & Vite | Tailwind CSS `v4.0`, Vite `v6` |
| Database | MySQL & Eloquent ORM | MySQL 8.4 (konfigurasi lokal Laragon) |
| Autentikasi & Otorisasi | Laravel Session Auth, Middleware & Policies | Registrasi publik dinonaktifkan (akun dibuat Admin) |
| Pengujian Otomatis | PHPUnit | PHPUnit `v11.5` (menggunakan SQLite `:memory:` pada `phpunit.xml`) |

### Catatan Kompatibilitas & Penyesuaian Teknis
1. **Laravel 12 Eksplisit:** Instalasi dikunci ke `laravel/laravel:^12.0` dan `livewire/livewire:3.*` agar sesuai spesifikasi TRD dan tetap kompatibel penuh dengan `illuminate/framework` v12.
2. **Autentikasi Terintegrasi:** Menggunakan *session authentication* bawaan Laravel (`AuthenticatedSessionController` + `LoginRequest` + pemeriksaan `is_active` + rate limiting) alih-alih Breeze UI agar tidak ada rute registrasi publik yang tidak dibutuhkan sesuai asumsi TRD.
3. **Akses Bersama (`is_shared`):** Tabel `documents` menyertakan kolom `is_shared` untuk memenuhi aturan akses TRD bahwa Staff hanya dapat melihat dokumen miliknya serta dokumen yang secara eksplisit ditandai dapat diakses bersama.

---

## Fitur Utama

1. **Autentikasi & Otorisasi Berbasis Role (`Admin` & `Staff`)**
   - Login, logout, validasi status akun aktif (`is_active`), pembatasan akses rute melalui middleware (`auth`, `active`, `admin`) dan Laravel Policies (`DocumentPolicy`, `DocumentCategoryPolicy`, `UserPolicy`, `ActivityLogPolicy`).
2. **Dashboard Dinamis**
   - **Dashboard Admin:** Ringkasan total dokumen, per status (`Draft`, `Review`, `Approved`, `Archived`), total pengguna aktif, dokumen terbaru, dan aktivitas terbaru langsung dari database.
   - **Dashboard Staff:** Ringkasan statistik dokumen milik sendiri, jumlah dokumen bersama yang tersedia, serta daftar dokumen terbaru milik Staff.
3. **Manajemen Dokumen (`Document CRUD`)**
   - Pembuatan, pembaruan metadata, penghapusan khusus dokumen `Draft`, penomoran dokumen manual atau generate otomatis (`DOC/YYYY/MM/XXXX`), serta pengaturan akses bersama (`is_shared`).
4. **Upload PDF Privat & Pratinjau Aman**
   - Validasi ketat backend: hanya PDF (ekstensi, MIME, dan pemeriksaan *magic bytes* `%PDF-`), maksimal **5 MB**, disimpan di `storage/app/private/documents/` dengan nama acak UUID. Unduhan dan pratinjau melewati otorisasi `DocumentFileController`.
5. **Document Versioning**
   - Setiap penggantian file menghasilkan versi baru (`v1`, `v2`, `v3`, ...) dengan catatan perubahan, pengunggah, ukuran file, dan waktu unggah. Versi lama tidak pernah ditimpa atau dihapus.
6. **Manajemen Status Operasional**
   - Transisi status tervalidasi di `DocumentStatus` & `DocumentService`:
     - `Draft → Review` (Staff pemilik / Admin)
     - `Review → Approved` (Admin)
     - `Review → Draft` (Admin — kembalikan untuk perbaikan)
     - `Approved → Archived` (Admin — arsipkan)
     - `Archived → Approved` (Admin — pulihkan)
   - Dokumen `Archived` bersifat hanya-baca (*read-only*) bagi Staff.
7. **Pencarian, Filter, Sorting, Pagination & Ekspor CSV**
   - Pencarian berdasarkan nomor dokumen, judul, dan deskripsi; filter kategori, status, pemilik, dan rentang tanggal; sorting kolom; pagination; tombol reset; serta ekspor daftar dokumen ke CSV sesuai filter dan hak akses.
8. **Manajemen Kategori & Pengguna (Admin)**
   - CRUD kategori dengan mekanisme aktif/nonaktif untuk menjaga integritas arsip yang sudah memakai kategori tersebut.
   - CRUD pengguna, penetapan role, dan aktivasi/nonaktivasi akun (dengan proteksi agar Admin tidak menonaktifkan/menurunkan role dirinya sendiri).
9. **Activity Log / Audit Trail (Admin)**
   - Mencatat login, logout, pembuatan/edit dokumen, unggah versi, perubahan status, arsip/pemulihan, pengelolaan kategori, dan pengguna secara *read-only*.

---

## Persyaratan Sistem

- **PHP** >= 8.2 (disarankan PHP 8.3) dengan ekstensi `pdo_mysql`, `pdo_sqlite`, `fileinfo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `zip`.
- **Composer** >= 2.6
- **Node.js** >= 20 & **NPM** >= 10
- **MySQL** >= 8.0 (atau MariaDB yang kompatibel)
- **Laragon** (atau web server Apache/Nginx lokal / `php artisan serve`)

---

## Cara Instalasi & Konfigurasi

1. **Masuk ke direktori proyek:**
   ```bash
   cd D:\laragon\www\ddms
   ```

2. **Pasang dependensi PHP & Node.js:**
   ```bash
   composer install
   npm install
   ```

3. **Siapkan file environment:**
   Salin `.env.example` menjadi `.env` (jika belum ada) dan pastikan konfigurasi database MySQL sesuai:
   ```env
   APP_NAME="DDMS"
   APP_URL=http://ddms.test
   APP_LOCALE=id
   APP_FALLBACK_LOCALE=id

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ddms_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

5. **Buat Database MySQL:**
   Buat database bernama `ddms_db` di MySQL / HeidiSQL / phpMyAdmin:
   ```sql
   CREATE DATABASE IF NOT EXISTS ddms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

6. **Jalankan Migration & Seeder:**
   ```bash
   php artisan migrate --seed
   ```
   *(Atau untuk mereset ulang dari awal saat development: `php artisan migrate:fresh --seed`)*

7. **Build Aset Frontend:**
   ```bash
   npm run build
   ```
   *(Untuk mode pengembangan dengan hot-reload: `npm run dev`)*

---

## Menjalankan Aplikasi di Laragon

1. Buka **Laragon** dan klik **Start All** (pastikan Apache/Nginx dan MySQL aktif).
2. Karena proyek berada di `D:\laragon\www\ddms`, Laragon otomatis menyediakan virtual host **`http://ddms.test`** (pastikan fitur *Auto virtual hosts* di Laragon aktif).
3. Alternatif tanpa virtual host: jalankan `php artisan serve` dari folder proyek lalu akses `http://127.0.0.1:8000`.

---

## Akun Demo (Lingkungan Development)

> **Peringatan:** Password demo berikut hanya untuk lingkungan pengembangan/demonstrasi lokal. Jangan gunakan kredensial ini pada lingkungan produksi.

| Nama | Email | Role | Status | Password |
|---|---|---|---|---|
| Administrator DDMS | `admin@ddms.test` | Admin | Aktif | `password` |
| Rina Kusuma | `staff@ddms.test` | Staff | Aktif | `password` |
| Budi Santoso | `budi.santoso@ddms.test` | Staff | Aktif | `password` |
| Dewi Lestari | `dewi.lestari@ddms.test` | Staff | Nonaktif | `password` |

---

## Struktur Folder Utama

```text
ddms/
├── app/
│   ├── Enums/                  # UserRole, DocumentStatus, ActivityAction
│   ├── Http/
│   │   ├── Controllers/        # AuthenticatedSessionController, DocumentFileController, DocumentExportController
│   │   ├── Middleware/         # EnsureUserIsAdmin, EnsureUserIsActive
│   │   └── Requests/           # LoginRequest
│   ├── Livewire/
│   │   ├── Admin/              # Categories (Index/Form), Users (Index/Form), ActivityLogIndex
│   │   ├── Dashboard/          # AdminDashboard, StaffDashboard
│   │   ├── Documents/          # DocumentIndex, DocumentForm, DocumentShow, DocumentVersions
│   │   └── Profile/            # ProfilePage
│   ├── Models/                 # User, DocumentCategory, Document, DocumentVersion, ActivityLog
│   ├── Policies/               # DocumentPolicy, DocumentCategoryPolicy, UserPolicy, ActivityLogPolicy
│   └── Services/               # DocumentService, DocumentVersionService, ActivityLogService
├── config/ddms.php             # Konfigurasi prefix nomor dokumen, storage disk, batas ukuran upload
├── database/
│   ├── factories/              # UserFactory, DocumentCategoryFactory, DocumentFactory
│   ├── migrations/             # Skema users, document_categories, documents, document_versions, activity_logs
│   └── seeders/                # DatabaseSeeder (akun demo, kategori, dokumen & file PDF contoh, log)
├── resources/
│   ├── css/app.css             # Konfigurasi Tailwind CSS v4 & tema warna DDMS
│   └── views/
│       ├── auth/login.blade.php
│       ├── components/         # status-badge, stat-card, empty-state, toast
│       ├── layouts/            # app.blade.php (sidebar & topbar), guest.blade.php
│       └── livewire/           # Tampilan Blade untuk seluruh komponen Livewire
├── routes/web.php              # Rute terproteksi role & otorisasi file
└── tests/
    ├── Feature/                # AuthAndRoleAccessTest, DocumentManagementTest, AdminManagementAndDashboardTest
    └── Unit/                   # DocumentStatusTest
```

---

## Menjalankan Automated Test

Pengujian otomatis menggunakan konfigurasi SQLite in-memory pada `phpunit.xml` sehingga aman dijalankan tanpa mengubah isi database MySQL `ddms_db`:

```bash
php artisan test
```

Cakupan pengujian meliputi:
- Login Admin & Staff, redirect berbasis role, penolakan kredensial salah & akun nonaktif, serta logging logout.
- Pembatasan akses rute Admin terhadap Staff (`403 Forbidden`) dan proteksi tamu (`302` ke `/login`).
- Pembuatan dokumen, penyimpanan PDF privat ber-UUID, penolakan file non-PDF / *spoofed* PDF / ukuran > 5 MB, serta validasi nomor dokumen unik.
- Penambahan versi baru tanpa menimpa versi lama.
- Isolasi akses dokumen privat antar Staff, akses baca untuk dokumen `is_shared`, dan sifat *read-only* dokumen `Archived` bagi Staff.
- Validasi transisi status (`Draft ↔ Review → Approved → Archived → Approved`) dan pencatatan `activity_logs`.
- Pencarian, filter, reset filter, ekspor CSV, manajemen kategori/pengguna, dan statistik dashboard dinamis.
