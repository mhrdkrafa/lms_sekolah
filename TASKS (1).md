# TASKS.md — Breakdown Tugas Pengembangan LMS Sekolah

Task diorganisir per fase sesuai roadmap di `PRD.md` §9. Checklist ini bisa diikuti berurutan oleh developer maupun AI coding agent. Format ID: `F{fase}-T{nomor}`.

---

## Fase 0 — Fondasi Proyek

- [ ] **F0-T1** Setup project Laravel 13 baru + konfigurasi `.env`, database MySQL
- [ ] **F0-T2** Install & konfigurasi Filament v4 (panel `admin`)
- [ ] **F0-T3** Tambahkan panel tambahan: `teacher`, `student`, `parent` (multi-panel setup)
- [ ] **F0-T4** Install & konfigurasi Filament Shield (Spatie Permission) + seed role dasar (super_admin, admin, kepala_sekolah, teacher, student, parent, finance_staff)
- [ ] **F0-T5** Migration & model: `users`, `teachers`, `students`, `guardians`, `guardian_student`
- [ ] **F0-T6** Resource Admin: CRUD Guru, Siswa, Orang Tua (+ relasi hubungan wali-siswa)
- [ ] **F0-T7** Setup Tailwind/Vite/Alpine.js sesuai default Filament v4, pastikan build production berjalan
- [ ] **F0-T8** Setup Spatie Activitylog untuk model kritikal (baseline)
- [ ] **F0-T9** Setup Queue (database driver minimal) + supervisor/worker config
- [ ] **F0-T10** Setup testing environment (Pest) + CI dasar (opsional GitHub Actions)

## Fase 1 — Manajemen Akademik

- [ ] **F1-T1** Migration & Resource: `academic_years`, `semesters` (dengan constraint hanya satu aktif)
- [ ] **F1-T2** Migration & Resource: `grade_levels`, `classrooms`, `classroom_student`
- [ ] **F1-T3** Migration & Resource: `subjects`
- [ ] **F1-T4** Migration & Resource: `class_subject_teacher` (penugasan guru per kelas per mapel per semester)
- [ ] **F1-T5** Migration & Resource: `schedules` (jadwal pelajaran) + tampilan jadwal mingguan per kelas
- [ ] **F1-T6** Fitur kenaikan kelas (bulk assign siswa ke `classroom` baru di tahun ajaran baru)
- [ ] **F1-T7** Policy/scoping: guru hanya melihat kelas & mapel yang diampu; siswa hanya melihat kelasnya sendiri
- [ ] **F1-T8** Panel Teacher: dashboard ringkas (kelas ampu, jadwal hari ini)
- [ ] **F1-T9** Migration & Resource: `academic_calendar_events`
- [ ] **F1-T10** Test: constraint satu tahun ajaran/semester aktif, scoping akses guru/siswa

## Fase 2 — Materi Pembelajaran & Tugas

- [ ] **F2-T1** Migration & model: `material_categories`, `materials`, `material_attachments`
- [ ] **F2-T2** Resource Teacher: form materi dengan **RichEditor (TipTap)** lengkap (heading, list, tabel, code block, image upload, embed video)
- [ ] **F2-T3** Fitur publish/draft/scheduled untuk materi + filter per kelas/mapel
- [ ] **F2-T4** Panel Student: halaman daftar materi per mapel + tampilan konten TipTap ter-render rapi
- [ ] **F2-T5** Migration & model: `material_progress` (tracking baca) + auto-mark saat siswa membuka materi
- [ ] **F2-T6** Migration & model: `material_comments` (opsional, diskusi threaded di materi)
- [ ] **F2-T7** Migration & Resource: `assignments`, `assignment_attachments` (instruksi tugas pakai RichEditor)
- [ ] **F2-T8** Panel Student: submit tugas (`assignment_submissions`) dengan validasi deadline & status telat
- [ ] **F2-T9** Panel Teacher: rekap pengumpulan tugas + form penilaian & feedback
- [ ] **F2-T10** Notifikasi otomatis: materi baru & tugas baru dipublish → siswa terkait
- [ ] **F2-T11** Test: sanitasi HTML RichEditor, validasi deadline submission, scoping akses materi per kelas

## Fase 3 — Ujian Online (CBT)

- [ ] **F3-T1** Migration & Resource: `question_banks`, `questions`, `question_options`
- [ ] **F3-T2** Form soal dengan RichEditor ringan (mendukung gambar untuk soal, tanpa video)
- [ ] **F3-T3** Import soal massal dari Excel/CSV ke bank soal
- [ ] **F3-T4** Migration & Resource: `exams`, `exam_questions` (pilih soal manual/acak dari bank soal)
- [ ] **F3-T5** Service: generator paket soal per siswa (randomize question & option order) sesuai konfigurasi exam
- [ ] **F3-T6** Migration & model: `exam_sessions`, `exam_answers`
- [ ] **F3-T7** Panel Student: halaman pengerjaan ujian (Alpine.js timer client-side + validasi waktu server-side saat submit)
- [ ] **F3-T8** Deteksi tab-switch / kehilangan fokus browser → increment `tab_switch_count`, log ke activity log
- [ ] **F3-T9** Service: auto-grading soal objektif (pilihan ganda, benar/salah) saat submit
- [ ] **F3-T10** Panel Teacher: penilaian manual untuk soal essay/isian singkat
- [ ] **F3-T11** Panel Teacher: laporan hasil ujian + analisis butir soal (tingkat kesulitan & daya beda dasar)
- [ ] **F3-T12** Panel Student: halaman hasil ujian (skor, pembahasan bila diizinkan)
- [ ] **F3-T13** Test: validasi waktu ujian server-side, auto-grading akurat, isolasi token sesi antar siswa

## Fase 4 — Presensi & Penilaian/Rapor Otomatis

- [ ] **F4-T1** Migration & Resource: `attendances` (presensi harian oleh wali kelas)
- [ ] **F4-T2** Fitur presensi per sesi mapel oleh guru mapel (form cepat per kelas per pertemuan)
- [ ] **F4-T3** Rekap kehadiran bulanan/semester per siswa
- [ ] **F4-T4** Migration & Resource: `grade_components`, `grade_weight_configs` (bobot nilai per mapel/semester, validasi total 100%)
- [ ] **F4-T5** Migration & model: `student_grades` (input nilai manual guru + auto-pull dari `assignment_submissions`/`exam_sessions`)
- [ ] **F4-T6** Service: kalkulasi `final_grades` berbasis bobot aktif + banding KKM
- [ ] **F4-T7** Migration & Resource: `student_attitudes` (nilai sikap oleh wali kelas)
- [ ] **F4-T8** Job: generate `report_cards` (kalkulasi nilai akhir semua mapel + presensi + sikap → render PDF)
- [ ] **F4-T9** Panel Teacher (wali kelas): preview & finalisasi rapor per siswa di kelasnya
- [ ] **F4-T10** Panel Student & Parent: lihat/unduh rapor per semester + histori semester sebelumnya
- [ ] **F4-T11** Fitur peringkat kelas (`rank_in_class`) berbasis rata-rata nilai akhir
- [ ] **F4-T12** Test: kalkulasi nilai akhir sesuai bobot, kalkulasi kehadiran, proteksi rapor final agar tidak diubah sembarangan

## Fase 5 — Pembayaran SPP & Keuangan

- [ ] **F5-T1** Migration & Resource: `billing_types`, `bills`
- [ ] **F5-T2** Job terjadwal: generate tagihan SPP bulanan otomatis per siswa aktif
- [ ] **F5-T3** Fitur denda keterlambatan otomatis (job harian cek `due_date` terlewat)
- [ ] **F5-T4** Migration & model: `payments` + integrasi Midtrans/Xendit (VA, QRIS, e-wallet)
- [ ] **F5-T5** Webhook handler payment gateway (verifikasi signature, update status `bills`/`payments`)
- [ ] **F5-T6** Fitur upload bukti transfer manual + verifikasi oleh staf keuangan
- [ ] **F5-T7** Migration & Resource: `invoices` (generate PDF invoice/kwitansi otomatis)
- [ ] **F5-T8** Panel Student & Parent: lihat tagihan, riwayat pembayaran, bayar langsung via gateway
- [ ] **F5-T9** Panel Admin/Finance: dashboard laporan keuangan (rekap per kelas/bulan, tunggakan)
- [ ] **F5-T10** Notifikasi reminder tagihan mendekati & lewat jatuh tempo (email + in-app)
- [ ] **F5-T11** Test: webhook signature validation, kalkulasi denda, akses tagihan hanya untuk siswa/ortu terkait

## Fase 6 — Portal Orang Tua, Notifikasi & Pengumuman

- [ ] **F6-T1** Panel Parent: dashboard ringkasan multi-anak (jika orang tua punya >1 anak terdaftar)
- [ ] **F6-T2** Migration & Resource: `announcements` (RichEditor) + targeting (semua/jenjang/kelas/role)
- [ ] **F6-T3** Sistem notifikasi terpusat (database notification + email) untuk seluruh event: tugas baru, nilai keluar, ujian dimulai, tagihan jatuh tempo, pengumuman baru
- [ ] **F6-T4** (Opsional) Integrasi WhatsApp Gateway untuk notifikasi kritikal (tagihan, pengumuman penting)
- [ ] **F6-T5** Kalender akademik terpadu di dashboard semua panel (event libur/ujian/kegiatan)
- [ ] **F6-T6** Test: targeting pengumuman akurat sesuai role/kelas/jenjang

## Fase 7 — Fitur Lanjutan (Opsional)

- [ ] **F7-T1** Modul PPDB: form pendaftaran publik + upload dokumen + status seleksi
- [ ] **F7-T2** Konversi data PPDB diterima → data induk siswa otomatis
- [ ] **F7-T3** Modul Perpustakaan Digital: katalog buku + peminjaman/pengembalian
- [ ] **F7-T4** Modul Gamifikasi: poin siswa dari penyelesaian materi/nilai tugas + leaderboard kelas
- [ ] **F7-T5** Export laporan lanjutan (Excel) untuk nilai, kehadiran, dan keuangan lintas kelas/jenjang
- [ ] **F7-T6** Dashboard analitik Kepala Sekolah (tren nilai, kehadiran, keuangan lintas waktu)

---

## Catatan Pengerjaan

- Setiap task idealnya menghasilkan minimal 1 migration (bila ada tabel baru), 1 Resource/Page Filament, dan test terkait sebelum dicentang selesai.
- Task fase 0 dan 1 adalah **blocker** untuk semua fase lain — selesaikan tuntas dahulu.
- Untuk task yang menyentuh **RichEditor (TipTap)**, **kalkulasi nilai**, atau **pembayaran**, wajib merujuk ke aturan bisnis kritis di `AGENTS.md` §6 sebelum implementasi.
- Update file ini (centang checklist) setiap task selesai agar progres project selalu sinkron dengan dokumen acuan.
