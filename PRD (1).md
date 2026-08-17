# PRD — Learning Management System (LMS) Sekolah

**Versi:** 1.0
**Status:** Draft untuk pengembangan
**Stack:** Laravel 13 · Filament v4.x · MySQL · Tailwind CSS · Alpine.js · Vite

---

## 1. Ringkasan Produk

LMS Sekolah adalah platform manajemen belajar-mengajar terintegrasi yang mencakup manajemen kelas, distribusi materi pembelajaran (dengan rich editor TipTap), ujian online (CBT), presensi, penilaian & rapor otomatis, hingga pembayaran SPP. Sistem dibangun di atas **Filament v4** sebagai admin panel utama dengan multi-panel untuk peran berbeda (Admin, Guru, Siswa, Orang Tua).

## 2. Latar Belakang & Tujuan

Sekolah membutuhkan satu sistem terpadu untuk menggantikan proses manual (Excel, WhatsApp, kertas) dalam hal:
- Distribusi materi & tugas
- Pelaksanaan ujian
- Pencatatan nilai & penyusunan rapor
- Penagihan & pencatatan pembayaran SPP
- Komunikasi sekolah ↔ orang tua

**Tujuan utama:**
1. Mengefisienkan proses administrasi akademik dan keuangan sekolah.
2. Memberi transparansi nilai, kehadiran, dan tagihan kepada siswa & orang tua secara real-time.
3. Mendukung ujian online yang aman, terukur, dan otomatis dinilai.
4. Menghasilkan rapor otomatis sesuai kalkulasi nilai yang dikonfigurasi.

## 3. Target Pengguna & Peran (Role)

| Role | Deskripsi |
|---|---|
| **Super Admin** | Mengelola seluruh sistem, konfigurasi tahun ajaran, user, izin akses |
| **Admin Sekolah / TU** | Mengelola data induk (siswa, guru, kelas), keuangan/SPP |
| **Kepala Sekolah** | Melihat dashboard & laporan lintas kelas, approval tertentu |
| **Guru / Wali Kelas** | Mengelola materi, tugas, ujian, presensi, input nilai kelas ampu |
| **Siswa** | Mengakses materi, mengumpulkan tugas, mengerjakan ujian, melihat nilai/rapor & tagihan |
| **Orang Tua/Wali** | Memantau progres, nilai, kehadiran, dan tagihan SPP anak |
| **Staf Keuangan** | Mengelola tagihan SPP, verifikasi pembayaran, laporan keuangan |

## 4. Tech Stack

- **Backend:** Laravel 13, PHP 8.3+
- **Admin/App Panel:** Filament v4.x (multi-panel: `admin`, `teacher`, `student`, `parent`)
- **Database:** MySQL 8
- **Frontend:** Tailwind CSS, Alpine.js, Vite
- **Rich Text Editor:** TipTap (via Filament v4 native RichEditor yang berbasis TipTap, dikustomisasi dengan extension tambahan — lihat AGENTS.md)
- **Queue/Job:** Laravel Queue (database/redis) untuk generate rapor PDF, notifikasi, kalkulasi nilai
- **Storage:** Local/S3-compatible untuk lampiran materi & bukti pembayaran
- **PDF:** Spatie Laravel PDF / DomPDF untuk rapor & invoice
- **Payment Gateway:** Midtrans / Xendit (VA, QRIS, e-wallet)
- **Notifikasi:** Mail, Database Notification, opsional WhatsApp Gateway (Fonnte/Wablas)
- **Permission:** Filament Shield (Spatie Permission)
- **Import/Export:** Filament Excel (import siswa, export nilai/rapor/laporan)
- **Activity Log:** Spatie Activitylog untuk audit trail nilai & pembayaran

## 5. Ruang Lingkup Fitur

### 5.1 Manajemen Akademik
- Tahun ajaran & semester (aktif/nonaktif)
- Jenjang & tingkat kelas (mis. Kelas 7A, XI IPA 1)
- Mata pelajaran & kurikulum
- Penempatan siswa per kelas per tahun ajaran (kenaikan kelas/rombel)
- Penugasan guru mata pelajaran & wali kelas
- Jadwal pelajaran (timetable) per kelas

### 5.2 Manajemen Materi Pembelajaran
- Rich editor **TipTap** (Filament v4 RichEditor) untuk menulis materi: teks terformat, gambar inline, tabel, code block, embed video/YouTube
- Kategori materi per mata pelajaran & bab/topik
- Lampiran file (PDF, PPT, dokumen), video upload/embed
- Status publish/draft & penjadwalan tayang
- Tracking siswa yang sudah membaca/menyelesaikan materi
- Komentar/diskusi per materi (opsional threaded Q&A)

### 5.3 Tugas & Pengumpulan
- Guru membuat tugas dengan deadline, lampiran, rubrik penilaian
- Siswa mengumpulkan file/teks jawaban sebelum/melewati deadline (dengan status telat)
- Penilaian tugas manual oleh guru + feedback komentar
- Rekap status pengumpulan per tugas

### 5.4 Ujian Online (CBT)
- Bank soal per mata pelajaran, kategori, tingkat kesulitan
- Jenis soal: pilihan ganda, pilihan ganda kompleks, benar/salah, essay, isian singkat
- Pembuatan paket ujian dari bank soal (manual/acak/random per siswa)
- Pengaturan: durasi, waktu mulai/selesai, jumlah percobaan, acak urutan soal & opsi
- Auto-grading untuk soal objektif; penilaian manual untuk essay
- Anti-kecurangan dasar: lock browser tab warning, deteksi keluar tab (log), token akses ujian
- Hasil & analisis butir soal (tingkat kesulitan, daya beda) pasca ujian

### 5.5 Presensi/Kehadiran
- Presensi harian per kelas oleh wali kelas
- Presensi per sesi mata pelajaran oleh guru mapel
- Status: hadir, sakit, izin, alpha, terlambat
- Rekap kehadiran bulanan/semester untuk rapor

### 5.6 Penilaian & Rapor Otomatis
- Komponen nilai terkonfigurasi: tugas, kuis, UTS, UAS, praktik, sikap
- Bobot nilai per komponen dapat dikonfigurasi per mata pelajaran
- KKM (Kriteria Ketuntasan Minimal) per mata pelajaran
- Kalkulasi nilai akhir otomatis dari komponen + hasil ujian online
- Catatan wali kelas & nilai sikap/kepribadian
- Generate rapor PDF otomatis (per siswa, per semester) siap cetak/unduh
- Riwayat rapor semua semester (histori akademik siswa)

### 5.7 Pembayaran SPP & Keuangan (diperluas)
- Generate tagihan SPP bulanan otomatis per siswa/kelas
- Jenis tagihan lain: uang pangkal, seragam, kegiatan, ekstrakurikuler, ujian
- Integrasi payment gateway (VA, QRIS, e-wallet) + upload bukti transfer manual
- Verifikasi pembayaran manual oleh staf keuangan
- Invoice & kwitansi otomatis (PDF)
- Denda keterlambatan otomatis (dikonfigurasi)
- Reminder tagihan (email/notifikasi/WhatsApp) mendekati/lewat jatuh tempo
- Laporan keuangan: rekap per kelas, per bulan, tunggakan, arus kas masuk
- Riwayat pembayaran & saldo per siswa

### 5.8 Portal Orang Tua
- Akun orang tua terhubung ke satu/lebih akun siswa (anak)
- Melihat nilai, rapor, kehadiran, tagihan & riwayat pembayaran anak
- Menerima notifikasi & pengumuman sekolah
- Melakukan pembayaran SPP langsung dari portal

### 5.9 Notifikasi & Pengumuman
- Pengumuman sekolah (broadcast per kelas/jenjang/semua)
- Notifikasi in-app, email, opsional WhatsApp gateway
- Notifikasi otomatis: tugas baru, nilai keluar, ujian akan dimulai, tagihan jatuh tempo

### 5.10 PPDB — Penerimaan Siswa Baru (opsional/fase lanjutan)
- Form pendaftaran online calon siswa
- Upload dokumen persyaratan
- Status seleksi & pengumuman kelulusan
- Konversi otomatis data siswa diterima ke data induk siswa

### 5.11 Perpustakaan Digital (opsional/fase lanjutan)
- Katalog buku/e-book referensi
- Peminjaman & pengembalian (jika ada buku fisik)

### 5.12 Kalender Akademik
- Event: libur, ujian, rapat, kegiatan sekolah
- Terhubung dengan jadwal ujian & deadline tugas

### 5.13 Dashboard & Laporan
- Dashboard Admin: statistik siswa, guru, keuangan, kehadiran
- Dashboard Guru: kelas ampu, tugas perlu dinilai, jadwal mengajar
- Dashboard Siswa: tugas mendekati deadline, nilai terbaru, tagihan
- Dashboard Ortu: ringkasan progres & tagihan anak
- Export laporan ke Excel/PDF (nilai, kehadiran, keuangan)

### 5.14 Gamifikasi (opsional/fase lanjutan)
- Poin/badge atas penyelesaian materi & nilai tugas untuk motivasi siswa

## 6. Non-Functional Requirements

- **Keamanan:** RBAC granular (Filament Shield), enkripsi data sensitif, audit log transaksi nilai & pembayaran, proteksi CSRF/XSS bawaan Laravel
- **Skalabilitas:** Queue untuk proses berat (generate rapor massal, kirim notifikasi massal)
- **Performa:** Caching untuk data referensi (tahun ajaran, mapel), eager loading relasi, indexing database yang tepat
- **Ketersediaan:** Backup database terjadwal, khususnya sebelum periode ujian & penutupan semester
- **Aksesibilitas & Responsif:** UI Filament v4 responsif untuk akses siswa/ortu dari mobile browser
- **Auditability:** Semua perubahan nilai & pembayaran tercatat siapa & kapan mengubah

## 7. Role & Permission Matrix (ringkas)

| Modul | Admin | Guru | Siswa | Ortu | Keuangan |
|---|:---:|:---:|:---:|:---:|:---:|
| Data induk (siswa/guru/kelas) | CRUD | Read | - | - | Read |
| Materi | Read | CRUD (kelas ampu) | Read | - | - |
| Tugas | Read | CRUD (kelas ampu) | Submit | Read | - |
| Ujian | Read | CRUD (kelas ampu) | Kerjakan | Read hasil | - |
| Presensi | Read/Update | Input (kelas ampu) | Read | Read | - |
| Nilai & Rapor | Read/Generate | Input (kelas ampu) | Read | Read | - |
| SPP/Tagihan | CRUD | - | Read/Bayar | Read/Bayar | CRUD/Verifikasi |
| Pengumuman | CRUD | Create (terbatas) | Read | Read | Read |

Detail lengkap izin diimplementasikan dengan Filament Shield per resource/action.

## 8. Alur Utama (High-Level User Flow)

1. **Guru** membuat materi (TipTap) → publish ke kelas → siswa membaca materi.
2. **Guru** membuat tugas → siswa mengumpulkan → guru menilai.
3. **Guru** menyusun ujian dari bank soal → siswa mengerjakan dalam window waktu → sistem auto-grade (+ manual untuk essay).
4. **Wali kelas** input presensi harian; guru mapel input presensi per sesi.
5. Sistem mengkalkulasi **nilai akhir** dari komponen nilai + hasil ujian sesuai bobot → wali kelas melengkapi nilai sikap/catatan → **rapor** digenerate per semester.
6. **Staf keuangan/admin** generate tagihan SPP bulanan → siswa/ortu membayar via gateway/manual → staf verifikasi → invoice terbit.
7. **Ortu** memantau semua progres & tagihan dari portal masing-masing.

## 9. Fase Pengembangan (Roadmap)

| Fase | Fokus |
|---|---|
| **Fase 0** | Setup project, autentikasi multi-panel, role & permission, data induk |
| **Fase 1** | Manajemen akademik (tahun ajaran, kelas, mapel, jadwal) |
| **Fase 2** | Materi pembelajaran (TipTap) + tugas & pengumpulan |
| **Fase 3** | Ujian online (bank soal, CBT, auto-grading) |
| **Fase 4** | Presensi + Penilaian & Rapor otomatis |
| **Fase 5** | Pembayaran SPP & modul keuangan + payment gateway |
| **Fase 6** | Portal orang tua, notifikasi, pengumuman, kalender akademik |
| **Fase 7** | Fitur lanjutan (opsional): PPDB, perpustakaan digital, gamifikasi |

Detail task per fase ada di **TASKS.md**.

## 10. Kriteria Sukses (Success Metrics)

- 100% guru aktif menggunakan modul materi & tugas dalam 1 bulan pertama rollout
- Waktu penyusunan rapor berkurang signifikan dibanding proses manual
- Tingkat keterlambatan pembayaran SPP menurun berkat reminder otomatis
- Tidak ada insiden kebocoran/kecurangan data ujian pada periode CBT

## 11. Risiko & Mitigasi

| Risiko | Mitigasi |
|---|---|
| Kecurangan saat ujian online | Randomisasi soal, deteksi tab-switch, token sesi ujian, batas waktu ketat |
| Kesalahan kalkulasi nilai/rapor | Unit test kalkulasi, preview rapor sebelum finalisasi, log perubahan nilai |
| Kegagalan payment gateway | Fallback pembayaran manual + upload bukti transfer, retry webhook |
| Beban server saat ujian serentak | Queue & caching, load testing sebelum jadwal ujian nasional/serentak |
| Resistensi pengguna (guru/ortu) | Onboarding & panduan penggunaan, UI sederhana berbasis Filament |
