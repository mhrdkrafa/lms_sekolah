# DATABASE.md — Skema Database LMS Sekolah

**Engine:** MySQL 8 · **ORM:** Eloquent (Laravel 13)
Semua tabel menggunakan `id` (bigint, PK), `created_at`, `updated_at`; tabel penting menambahkan `deleted_at` (SoftDeletes) dan dicatat oleh Spatie Activitylog bila disebutkan.

---

## 1. Identitas & Akses

### `users`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| name | string | |
| email | string unique | |
| username | string unique nullable | login alternatif |
| password | string | |
| phone | string nullable | |
| avatar | string nullable | path storage |
| is_active | boolean default true | |
| last_login_at | timestamp nullable | |
| email_verified_at | timestamp nullable | |
| deleted_at | timestamp nullable (SoftDeletes) | |

Relasi: `roles` (Spatie Permission, many-to-many), one-to-one ke `students`, `teachers`, atau `parents` sesuai role.

### `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`
Standar **Spatie Laravel-Permission** (dipakai Filament Shield). Role dasar: `super_admin`, `admin`, `kepala_sekolah`, `teacher`, `student`, `parent`, `finance_staff`.

### `teachers`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| user_id | FK users | |
| nip | string unique nullable | Nomor Induk Pegawai |
| gender | enum(L,P) | |
| birth_place | string nullable | |
| birth_date | date nullable | |
| address | text nullable | |
| employment_status | enum(tetap,honorer,kontrak) | |
| joined_at | date nullable | |

### `students`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| user_id | FK users | |
| nis | string unique | Nomor Induk Siswa |
| nisn | string unique nullable | |
| gender | enum(L,P) | |
| birth_place | string nullable | |
| birth_date | date nullable | |
| address | text nullable | |
| enrollment_date | date | tanggal masuk |
| status | enum(active,graduated,transferred,dropped_out) default active | |

### `parents` (nama tabel `guardians` untuk hindari reserved word)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| user_id | FK users | |
| occupation | string nullable | |
| phone_alt | string nullable | |

### `guardian_student` (pivot)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| guardian_id | FK guardians | |
| student_id | FK students | |
| relationship_type | enum(ayah,ibu,wali_lain) | |

---

## 2. Struktur Akademik

### `academic_years`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| name | string | mis. "2026/2027" |
| is_active | boolean default false | hanya satu aktif |
| start_date | date | |
| end_date | date | |

### `semesters`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| academic_year_id | FK academic_years | |
| name | enum(ganjil,genap) | |
| is_active | boolean default false | |
| start_date | date | |
| end_date | date | |

### `grade_levels` (tingkat, mis. Kelas 7 / Kelas X)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| name | string | |
| level_order | integer | untuk urutan |

### `classrooms` (rombel, mis. 7A, XI IPA 1)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| academic_year_id | FK academic_years | |
| grade_level_id | FK grade_levels | |
| name | string | mis. "7A" |
| homeroom_teacher_id | FK teachers nullable | wali kelas |
| capacity | integer nullable | |

### `classroom_student` (penempatan siswa per tahun ajaran/rombel)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| classroom_id | FK classrooms | |
| student_id | FK students | |
| status | enum(active,moved,graduated) default active | |

### `subjects` (mata pelajaran)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| code | string unique | |
| name | string | |
| kkm | decimal(5,2) default 75 | Kriteria Ketuntasan Minimal default |
| description | text nullable | |

### `class_subject_teacher` (penugasan guru mapel per kelas per semester)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| classroom_id | FK classrooms | |
| subject_id | FK subjects | |
| teacher_id | FK teachers | |
| semester_id | FK semesters | |
| grade_weight_config_id | FK grade_weight_configs nullable | bobot nilai khusus (jika override) |

### `schedules` (jadwal pelajaran)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| class_subject_teacher_id | FK class_subject_teacher | |
| day_of_week | tinyint (1-7) | |
| start_time | time | |
| end_time | time | |
| room | string nullable | |

### `academic_calendar_events`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| semester_id | FK semesters | |
| title | string | |
| description | text nullable | |
| type | enum(libur,ujian,kegiatan,rapat) | |
| start_date | date | |
| end_date | date | |

---

## 3. Materi Pembelajaran

### `material_categories`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| subject_id | FK subjects | |
| name | string | mis. nama bab/topik |
| order | integer default 0 | |

### `materials`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| class_subject_teacher_id | FK class_subject_teacher | |
| material_category_id | FK material_categories nullable | |
| title | string | |
| content | longtext | HTML dari TipTap RichEditor |
| status | enum(draft,published,scheduled) default draft | |
| published_at | timestamp nullable | |
| created_by | FK users | |
| deleted_at | timestamp nullable (SoftDeletes) | |

### `material_attachments`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| material_id | FK materials | |
| file_path | string | |
| file_type | enum(pdf,doc,ppt,video,image,other) | |
| file_name | string | |
| file_size | integer | bytes |

### `material_progress` (tracking dibaca siswa)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| material_id | FK materials | |
| student_id | FK students | |
| is_completed | boolean default false | |
| read_at | timestamp nullable | |

### `material_comments`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| material_id | FK materials | |
| user_id | FK users | |
| parent_id | FK material_comments nullable | untuk threaded reply |
| content | text | |

---

## 4. Tugas & Pengumpulan

### `assignments`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| class_subject_teacher_id | FK class_subject_teacher | |
| title | string | |
| instructions | longtext | dari TipTap |
| max_score | decimal(5,2) default 100 | |
| due_date | timestamp | |
| allow_late_submission | boolean default true | |

### `assignment_attachments`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| assignment_id | FK assignments | |
| file_path | string | |
| file_name | string | |

### `assignment_submissions`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| assignment_id | FK assignments | |
| student_id | FK students | |
| content | longtext nullable | jawaban teks |
| file_path | string nullable | |
| submitted_at | timestamp | |
| is_late | boolean default false | |
| score | decimal(5,2) nullable | |
| feedback | text nullable | |
| graded_by | FK users nullable | |
| graded_at | timestamp nullable | |

---

## 5. Ujian Online (CBT)

### `question_banks`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| subject_id | FK subjects | |
| name | string | |
| created_by | FK users | |

### `questions`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| question_bank_id | FK question_banks | |
| type | enum(single_choice,multi_choice,true_false,essay,short_answer) | |
| content | longtext | HTML dari TipTap (bisa gambar/rumus) |
| difficulty | enum(mudah,sedang,sulit) default sedang | |
| score_default | decimal(5,2) default 1 | |
| explanation | text nullable | pembahasan |

### `question_options`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| question_id | FK questions | |
| content | text | |
| is_correct | boolean default false | |
| order | integer default 0 | |

### `exams`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| class_subject_teacher_id | FK class_subject_teacher | |
| title | string | |
| type | enum(kuis,uts,uas,ulangan_harian) | |
| duration_minutes | integer | |
| start_time | timestamp | |
| end_time | timestamp | |
| max_attempts | integer default 1 | |
| randomize_questions | boolean default true | |
| randomize_options | boolean default true | |
| passing_score | decimal(5,2) nullable | |
| status | enum(draft,published,closed) default draft | |

### `exam_questions` (pivot, soal masuk ke ujian)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| exam_id | FK exams | |
| question_id | FK questions | |
| score | decimal(5,2) | override skor per ujian |
| order | integer default 0 | |

### `exam_sessions` (sesi pengerjaan per siswa)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| exam_id | FK exams | |
| student_id | FK students | |
| token | string unique | token akses sesi |
| attempt_number | integer default 1 | |
| started_at | timestamp nullable | |
| finished_at | timestamp nullable | |
| status | enum(not_started,in_progress,submitted,expired) default not_started | |
| tab_switch_count | integer default 0 | indikasi kecurangan |
| total_score | decimal(6,2) nullable | |
| is_passed | boolean nullable | |

### `exam_answers`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| exam_session_id | FK exam_sessions | |
| question_id | FK questions | |
| selected_option_ids | json nullable | untuk pilihan ganda |
| answer_text | longtext nullable | untuk essay/isian |
| score | decimal(5,2) nullable | |
| is_correct | boolean nullable | |
| graded_by | FK users nullable | untuk essay manual |
| graded_at | timestamp nullable | |

---

## 6. Presensi

### `attendances`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| student_id | FK students | |
| classroom_id | FK classrooms | |
| class_subject_teacher_id | FK class_subject_teacher nullable | null = presensi harian, terisi = presensi per mapel |
| date | date | |
| status | enum(hadir,sakit,izin,alpha,terlambat) | |
| note | string nullable | |
| recorded_by | FK users | |

Unique index: (`student_id`,`date`,`class_subject_teacher_id`).

---

## 7. Penilaian & Rapor

### `grade_components` (komponen nilai: tugas, kuis, UTS, UAS, praktik, sikap)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| name | string | |
| code | string unique | |

### `grade_weight_configs` (bobot per mapel/kelas)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| subject_id | FK subjects | |
| semester_id | FK semesters | |
| grade_component_id | FK grade_components | |
| weight_percentage | decimal(5,2) | total per subject harus 100% |

### `student_grades` (nilai per komponen per siswa, hasil agregasi/manual)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| student_id | FK students | |
| class_subject_teacher_id | FK class_subject_teacher | |
| grade_component_id | FK grade_components | |
| source_type | enum(manual,assignment,exam) | asal nilai |
| source_id | bigint nullable | polymorphic ref ke assignment/exam jika relevan |
| score | decimal(5,2) | |
| note | text nullable | |
| input_by | FK users | |

### `final_grades` (nilai akhir terkalkulasi per mapel per semester)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| student_id | FK students | |
| class_subject_teacher_id | FK class_subject_teacher | |
| final_score | decimal(5,2) | hasil kalkulasi berbobot |
| predicate | string nullable | mis. A/B/C atau "Tuntas/Belum Tuntas" |
| is_above_kkm | boolean | |
| teacher_note | text nullable | |
| calculated_at | timestamp | |

### `student_attitudes` (nilai sikap per semester, oleh wali kelas)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| student_id | FK students | |
| semester_id | FK semesters | |
| spiritual_score | string nullable | predikat |
| social_score | string nullable | predikat |
| homeroom_note | text nullable | catatan wali kelas |
| input_by | FK teachers | |

### `report_cards` (rapor tergenerate)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| student_id | FK students | |
| semester_id | FK semesters | |
| classroom_id | FK classrooms | |
| pdf_path | string nullable | |
| attendance_summary | json nullable | rekap hadir/sakit/izin/alpha |
| rank_in_class | integer nullable | |
| status | enum(draft,final) default draft | |
| generated_at | timestamp nullable | |
| finalized_by | FK users nullable | |

---

## 8. Keuangan / SPP

### `billing_types` (jenis tagihan: SPP, uang pangkal, seragam, dll)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| name | string | |
| is_recurring | boolean default false | true untuk SPP bulanan |

### `bills` (tagihan per siswa)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| student_id | FK students | |
| billing_type_id | FK billing_types | |
| academic_year_id | FK academic_years | |
| period | string nullable | mis. "2026-08" untuk SPP bulanan |
| amount | decimal(12,2) | |
| late_fee | decimal(12,2) default 0 | |
| due_date | date | |
| status | enum(unpaid,partial,paid,overdue,cancelled) default unpaid | |

### `payments`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| bill_id | FK bills | |
| amount_paid | decimal(12,2) | |
| method | enum(va,qris,ewallet,transfer_manual,cash) | |
| payment_gateway_ref | string nullable | ID transaksi gateway |
| proof_file_path | string nullable | bukti transfer manual |
| status | enum(pending,verified,rejected) default pending | |
| paid_at | timestamp nullable | |
| verified_by | FK users nullable | |
| verified_at | timestamp nullable | |

### `invoices`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| bill_id | FK bills | |
| invoice_number | string unique | |
| pdf_path | string nullable | |
| issued_at | timestamp | |

---

## 9. Notifikasi & Pengumuman

### `announcements`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| title | string | |
| content | longtext | dari TipTap |
| target_type | enum(all,grade_level,classroom,role) | |
| target_id | bigint nullable | |
| published_at | timestamp nullable | |
| created_by | FK users | |

### `notifications`
Menggunakan tabel bawaan **Laravel Notifications** (`notifications`: id uuid, type, notifiable, data json, read_at).

---

## 10. Fitur Lanjutan (opsional, fase berikutnya)

### `ppdb_registrations`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| full_name | string | |
| nisn | string nullable | |
| documents | json nullable | path dokumen upload |
| status | enum(submitted,verified,accepted,rejected) default submitted | |
| grade_level_id | FK grade_levels | |
| academic_year_id | FK academic_years | |

### `library_books`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| title | string | |
| author | string nullable | |
| stock | integer default 0 | |
| category | string nullable | |

### `library_loans`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| library_book_id | FK library_books | |
| student_id | FK students | |
| borrowed_at | date | |
| due_date | date | |
| returned_at | date nullable | |

### `student_points` (gamifikasi)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| student_id | FK students | |
| points | integer | |
| reason | string | |
| source_type | string nullable | polymorphic |
| source_id | bigint nullable | |

---

## 11. Catatan Desain

- Semua FK menggunakan `onDelete('restrict')` untuk data transaksional penting (nilai, pembayaran) agar histori tidak hilang; gunakan `cascade` hanya untuk tabel pivot/anak murni (mis. `question_options`, `material_attachments`).
- Kolom `content`/`instructions` yang diisi dari **Filament RichEditor (TipTap)** disimpan sebagai `longtext` berisi HTML tersanitasi (gunakan `HtmlPurifier` atau sanitasi bawaan Filament) — lihat AGENTS.md § TipTap.
- Tabel besar & sering di-query (`attendances`, `student_grades`, `exam_answers`, `bills`) wajib diberi index komposit sesuai kolom filter utama.
- Gunakan `academic_year_id`/`semester_id` sebagai partition logis di hampir semua tabel transaksional agar data histori antar tahun ajaran tidak tercampur saat kenaikan kelas.
