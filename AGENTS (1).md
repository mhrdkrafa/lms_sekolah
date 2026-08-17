# AGENTS.md — Panduan untuk AI Coding Agent

Dokumen ini adalah acuan wajib bagi AI coding agent (Claude Code atau sejenisnya) yang bekerja di repository **LMS Sekolah** ini. Baca file ini, `PRD.md`, dan `DATABASE.md` sebelum mengerjakan task apa pun dari `TASKS.md`.

---

## 1. Ringkasan Proyek

LMS Sekolah: manajemen kelas, materi (TipTap), ujian online, presensi, rapor otomatis, dan pembayaran SPP. Lihat `PRD.md` untuk ruang lingkup fitur dan `DATABASE.md` untuk skema data.

## 2. Tech Stack & Versi

| Komponen | Versi/Detail |
|---|---|
| PHP | 8.3+ |
| Laravel | 13.x |
| Filament | v4.x (gunakan syntax & API v4, **bukan** v3 — banyak breaking changes) |
| Database | MySQL 8 |
| CSS | Tailwind CSS (via Filament v4 default theming) |
| JS | Alpine.js (bawaan Filament), Vite sebagai bundler |
| Rich Editor | TipTap — via Filament v4 `RichEditor` form component (native TipTap-based) |
| Permission | `filament/spatie-laravel-permission` a.k.a Filament Shield |
| Excel Import/Export | `filament/spatie-laravel-media-library` (lampiran) + `pxlrbt/filament-excel` atau setara |
| PDF | `spatie/laravel-pdf` atau `barryvdh/laravel-dompdf` |
| Activity Log | `spatie/laravel-activitylog` |
| Payment Gateway | Midtrans/Xendit SDK resmi |
| Testing | Pest PHP |

## 3. Perintah Penting

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate

php artisan migrate --seed
php artisan storage:link

npm run dev        # development
npm run build       # production build assets

php artisan test    # jalankan test suite (Pest)
vendor/bin/pint      # code style fixer (WAJIB sebelum commit)
php artisan filament:upgrade
```

Selalu jalankan `vendor/bin/pint` dan `php artisan test` sebelum menganggap sebuah task selesai.

## 4. Struktur Folder & Konvensi Filament v4

Proyek menggunakan **multi-panel Filament**:

```
app/
  Filament/
    Admin/            # panel admin (super_admin, admin, kepala_sekolah, finance_staff)
      Resources/
      Pages/
      Widgets/
    Teacher/          # panel guru
      Resources/
      Pages/
      Widgets/
    Student/           # panel siswa
      Pages/
      Widgets/
    Parent/            # panel orang tua
      Pages/
      Widgets/
  Models/
  Policies/
  Services/            # business logic berat (kalkulasi nilai, generate rapor, payment gateway)
  Jobs/                # queue jobs (generate rapor massal, kirim notifikasi)
  Actions/             # single-purpose action classes
  Enums/               # enum untuk status (BillStatus, ExamStatus, dll — gunakan native PHP enum)
database/
  migrations/
  seeders/
  factories/
```

**Aturan penamaan panel:** setiap panel didaftarkan lewat `app/Providers/Filament/{Panel}PanelProvider.php`. Jangan mencampur resource lintas panel — resource Admin tidak boleh diakses langsung dari panel Teacher; gunakan **Policy** berbasis role untuk membatasi akses, bukan hanya menyembunyikan navigasi.

### Konvensi Resource Filament v4
- Gunakan `Schema` (bukan `Form` seperti di v3) untuk form definition sesuai API v4: method `form(Schema $schema)`.
- Gunakan `Table` API v4 terbaru: relation manager memakai `RelationManager` dengan konvensi v4.
- Setiap Resource yang berkaitan dengan data akademik/nilai/pembayaran **wajib** dibatasi query-nya lewat Eloquent global scope atau `getEloquentQuery()` override sesuai role (mis. guru hanya melihat siswa di kelas ampu-nya; ortu hanya melihat data anaknya).
- Gunakan `Infolist` (bukan custom Blade) untuk halaman detail/view read-only (rapor, hasil ujian, detail tagihan).

## 5. TipTap RichEditor di Filament v4

Materi pembelajaran, instruksi tugas, isi soal, dan pengumuman menggunakan `Forms\Components\RichEditor` bawaan Filament v4 (berbasis TipTap).

**Wajib:**
- Aktifkan toolbar lengkap untuk materi pembelajaran: heading, bold/italic, list, blockquote, code block, table, link, image upload.
- Untuk upload gambar inline, arahkan disk storage ke disk `public` atau S3-compatible sesuai `.env`, dan batasi ukuran file (mis. maks 5MB) serta tipe file gambar yang diizinkan.
- Sanitasi HTML output sebelum disimpan bila ada kebutuhan render di luar Filament (mis. export ke PDF rapor/materi) — gunakan `HtmlSanitizer` Symfony atau utilitas sejenis, jangan percaya HTML mentah untuk fitur print/export.
- Untuk soal ujian (`questions.content`), gunakan instance RichEditor yang **lebih sederhana** (tanpa upload video) karena akan dirender ulang ke siswa saat ujian — prioritaskan kecepatan load halaman ujian.
- Jika butuh extension TipTap kustom (mis. embed video YouTube, formula matematika), gunakan mekanisme *custom TipTap extension registration* yang disediakan Filament v4 (`RichEditor::make()->extraInputAttributes()` / plugin API resmi Filament v4) — jangan fork paket inti.
- Selalu cek dokumentasi resmi Filament v4 untuk API RichEditor terbaru sebelum implementasi, karena ini komponen yang sering diperbarui.

## 6. Aturan Bisnis Kritis (Jangan Dilanggar)

1. **Kalkulasi nilai akhir** (`final_grades`) harus selalu berbasis `grade_weight_configs` yang aktif untuk semester terkait — jangan hardcode bobot di kode.
2. **Rapor** (`report_cards`) yang berstatus `final` tidak boleh diubah datanya secara langsung; perubahan setelah finalisasi harus melalui alur revisi eksplisit (log siapa & kenapa).
3. **Sesi ujian** (`exam_sessions`) harus divalidasi server-side untuk waktu mulai/selesai — jangan percaya timer di client (Alpine.js) sebagai satu-satunya sumber kebenaran; validasi ulang di server saat submit.
4. **Pembayaran** via gateway wajib diverifikasi lewat webhook signature resmi Midtrans/Xendit, bukan hanya redirect callback dari client.
5. **Data siswa/nilai/tagihan** harus selalu di-scope berdasarkan `academic_year_id`/`semester_id` aktif kecuali eksplisit meminta histori.
6. Semua perubahan pada `student_grades`, `final_grades`, dan `payments` harus tercatat di **activity log**.
7. Orang tua (`guardians`) hanya boleh mengakses data siswa yang terhubung lewat `guardian_student` — terapkan di Policy, bukan hanya query manual di setiap tempat.

## 7. Coding Standards

- Ikuti **PSR-12** & Laravel conventions; jalankan `vendor/bin/pint` sebelum commit.
- Gunakan **PHP native enum** (bukan string constant) untuk status (`BillStatus`, `ExamSessionStatus`, dll), disimpan sebagai string di database.
- Business logic berat (kalkulasi rapor, generate invoice, integrasi payment gateway) **wajib** ditaruh di `app/Services/` atau `app/Actions/`, bukan di dalam Resource/Livewire class — Resource hanya untuk presentasi.
- Proses berat/async (generate rapor massal, kirim notifikasi massal, sinkronisasi payment gateway) wajib lewat **Queue Job** di `app/Jobs/`.
- Setiap Model baru wajib punya: `$fillable`/`$guarded` eksplisit, relasi Eloquent lengkap, dan factory untuk testing.
- Tulis **Pest test** minimal untuk: kalkulasi nilai akhir, auto-grading ujian, kalkulasi denda SPP, dan otorisasi akses lintas role (mis. siswa A tidak bisa lihat nilai siswa B).
- Migration harus reversible (`down()` diisi dengan benar) dan menyertakan index yang relevan (lihat catatan di `DATABASE.md` §11).

## 8. Keamanan

- Semua endpoint/panel wajib melalui middleware autentikasi + role check Filament Shield.
- Validasi input server-side selalu ada meski sudah divalidasi di form Filament (jangan andalkan validasi client-side saja).
- File upload (materi, bukti pembayaran, dokumen PPDB) divalidasi tipe MIME & ukuran, disimpan di luar public root jika berupa dokumen sensitif (bukti pembayaran), disajikan lewat signed URL/controller dengan authorization check.
- Jangan pernah expose `question_options.is_correct` ke response yang diterima siswa sebelum ujian selesai/dinilai.

## 9. Alur Kerja Git & Task

- Branch per fitur: `feature/{nama-fitur}` mengacu ke nomor task di `TASKS.md`, mis. `feature/f2-t3-rich-editor-materi`.
- Commit message ringkas & deskriptif, boleh Bahasa Indonesia atau Inggris asal konsisten per repo.
- Sebelum menandai task selesai di `TASKS.md`, pastikan: migration jalan bersih dari kosong (`migrate:fresh --seed`), test terkait lulus, dan `pint` bersih.
- Kerjakan task sesuai urutan fase di `TASKS.md` — jangan mulai fase berikutnya sebelum fase sebelumnya punya fondasi data yang solid (terutama fase 0–1 karena semua modul lain bergantung padanya).

## 10. Hal yang Harus Dicek Sebelum Mulai Coding

- [ ] Sudah baca bagian relevan `PRD.md` untuk fitur yang dikerjakan?
- [ ] Sudah cek skema tabel terkait di `DATABASE.md`?
- [ ] Apakah butuh Policy/scope baru untuk role tertentu?
- [ ] Apakah ada proses berat yang harus di-queue?
- [ ] Apakah field yang disimpan dari RichEditor perlu sanitasi tambahan untuk export PDF?
