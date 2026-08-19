<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Assignment;
use App\Models\Bill;
use App\Models\BillingType;
use App\Models\Classroom;
use App\Models\ClassSubjectTeacher;
use App\Models\GradeLevel;
use App\Models\Guardian;
use App\Models\Material;
use App\Models\MaterialCategory;
use App\Models\Question;
use App\Models\QuestionBank;
use App\Models\Schedule;
use App\Models\Semester;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class PresentationSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users (Admin)
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@sekolah.sch.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
            ]
        );
        if (!$adminUser->hasRole('super_admin')) {
            $adminUser->assignRole('super_admin');
        }

        // 2. Academic Years & Semesters
        $academicYears = [
            ['name' => '2025/2026', 'is_active' => false, 'start_date' => '2025-07-15', 'end_date' => '2026-06-15'],
            ['name' => '2026/2027', 'is_active' => true, 'start_date' => '2026-07-15', 'end_date' => '2027-06-15'],
        ];

        foreach ($academicYears as $ay) {
            $academicYear = AcademicYear::firstOrCreate(['name' => $ay['name']], [
                'is_active' => $ay['is_active'],
                'start_date' => $ay['start_date'],
                'end_date' => $ay['end_date']
            ]);
            
            Semester::firstOrCreate(
                ['academic_year_id' => $academicYear->id, 'name' => 'ganjil'],
                [
                    'is_active' => $ay['is_active'],
                    'start_date' => Carbon::parse($ay['start_date'])->format('Y-m-d'),
                    'end_date' => Carbon::parse($ay['start_date'])->addMonths(6)->subDay()->format('Y-m-d'),
                ]
            );
            Semester::firstOrCreate(
                ['academic_year_id' => $academicYear->id, 'name' => 'genap'],
                [
                    'is_active' => false,
                    'start_date' => Carbon::parse($ay['start_date'])->addMonths(6)->format('Y-m-d'),
                    'end_date' => Carbon::parse($ay['end_date'])->format('Y-m-d'),
                ]
            );
        }

        $activeSemester = Semester::where('is_active', true)->first();

        // 3. Grade Levels
        $gradeLevels = [
            ['name' => 'Kelas X', 'level_order' => 10],
            ['name' => 'Kelas XI', 'level_order' => 11],
            ['name' => 'Kelas XII', 'level_order' => 12],
        ];
        foreach ($gradeLevels as $gl) {
            GradeLevel::firstOrCreate(['level_order' => $gl['level_order']], ['name' => $gl['name']]);
        }

        // 4. Classrooms
        $activeYear = AcademicYear::where('is_active', true)->first();
        $classroomsData = [
            ['name' => 'X MIPA 1', 'level_order' => 10],
            ['name' => 'X MIPA 2', 'level_order' => 10],
            ['name' => 'XI IPS 1', 'level_order' => 11],
            ['name' => 'XII MIPA 1', 'level_order' => 12],
        ];
        $classrooms = [];
        foreach ($classroomsData as $c) {
            $gl = GradeLevel::where('level_order', $c['level_order'])->first();
            $classrooms[] = Classroom::firstOrCreate(
                ['name' => $c['name'], 'academic_year_id' => $activeYear->id],
                ['grade_level_id' => $gl->id, 'capacity' => 30]
            );
        }

        // 5. Subjects
        $subjectsData = [
            ['name' => 'Matematika Lanjut', 'code' => 'MTK-L'],
            ['name' => 'Bahasa Indonesia', 'code' => 'BIN'],
            ['name' => 'Informatika', 'code' => 'INF'],
            ['name' => 'Pendidikan Pancasila', 'code' => 'PPKN'],
        ];
        $subjects = [];
        foreach ($subjectsData as $s) {
            $subjects[] = Subject::firstOrCreate(['code' => $s['code']], ['name' => $s['name']]);
        }

        // 6. Teachers
        $teachersData = [
            ['name' => 'Budi Santoso, S.Pd.', 'nip' => '198001012005011001', 'email' => 'budi@sekolah.sch.id'],
            ['name' => 'Siti Aminah, M.Pd.', 'nip' => '198202022006022002', 'email' => 'siti@sekolah.sch.id'],
            ['name' => 'Ahmad Fauzi, S.Kom.', 'nip' => '198503032007031003', 'email' => 'ahmad@sekolah.sch.id'],
        ];
        $teachers = [];
        foreach ($teachersData as $t) {
            $user = User::firstOrCreate(
                ['email' => $t['email']],
                ['name' => $t['name'], 'password' => Hash::make('password'), 'phone' => '0812' . rand(10000000, 99999999)]
            );
            if (!$user->hasRole('teacher')) $user->assignRole('teacher');

            $teachers[] = Teacher::firstOrCreate(
                ['nip' => $t['nip']],
                ['user_id' => $user->id, 'address' => 'Jl. Pendidikan No. ' . rand(1, 100), 'gender' => array_rand(array_flip(['L', 'P'])), 'employment_status' => 'tetap', 'joined_at' => Carbon::now()->subYears(5)->format('Y-m-d')]
            );
        }

        // 7. Guardians (Parents)
        $guardians = [];
        for ($i = 1; $i <= 5; $i++) {
            $user = User::firstOrCreate(
                ['email' => "ortu$i@gmail.com"],
                ['name' => "Bapak/Ibu Ortu $i", 'password' => Hash::make('password'), 'phone' => '0813' . rand(10000000, 99999999)]
            );
            if (!$user->hasRole('parent')) $user->assignRole('parent');

            $guardians[] = Guardian::firstOrCreate(
                ['user_id' => $user->id],
                ['phone_alt' => '0813' . rand(10000000, 99999999), 'occupation' => array_rand(array_flip(['PNS', 'Wiraswasta', 'Karyawan Swasta']))]
            );
        }

        // 8. Students
        $students = [];
        $names = ['Agus', 'Bima', 'Citra', 'Dewi', 'Eko', 'Fitri', 'Gilang', 'Hani', 'Iwan', 'Joko'];
        foreach ($names as $idx => $name) {
            $user = User::firstOrCreate(
                ['email' => strtolower($name) . '@siswa.sch.id'],
                ['name' => "$name Pratama", 'password' => Hash::make('password'), 'phone' => '0857' . rand(10000000, 99999999)]
            );
            if (!$user->hasRole('student')) $user->assignRole('student');

            $student = Student::firstOrCreate(
                ['nis' => '26' . str_pad($idx, 3, '0', STR_PAD_LEFT)],
                [
                    'user_id' => $user->id,
                    'nisn' => '006' . str_pad($idx, 7, '0', STR_PAD_LEFT),
                    'gender' => array_rand(array_flip(['L', 'P'])),
                    'birth_place' => 'Jakarta',
                    'birth_date' => Carbon::now()->subYears(16)->subDays(rand(1, 300))->format('Y-m-d'),
                    'address' => 'Jl. Siswa No. ' . rand(1, 50),
                    'enrollment_date' => Carbon::now()->subMonths(2)->format('Y-m-d'),
                    'status' => 'active',
                ]
            );
            
            $student->guardians()->syncWithoutDetaching([$guardians[array_rand($guardians)]->id]);
            $student->classrooms()->syncWithoutDetaching([$classrooms[array_rand($classrooms)]->id => ['status' => 'active']]);
            $students[] = $student;
        }

        // 9. Class Subject Teacher (Penugasan)
        $cst = [];
        foreach ($classrooms as $c) {
            foreach ($subjects as $s) {
                $cst[] = ClassSubjectTeacher::firstOrCreate([
                    'classroom_id' => $c->id,
                    'subject_id' => $s->id,
                    'semester_id' => $activeSemester->id,
                ], [
                    'teacher_id' => $teachers[array_rand($teachers)]->id,
                ]);
            }
        }

        // 10. Operational Data (Materials, Assignments, Question Banks)
        foreach (array_slice($cst, 0, 3) as $cstRecord) {
            $cat = MaterialCategory::firstOrCreate(
                ['subject_id' => $cstRecord->subject_id, 'name' => 'Bab 1: Pendahuluan']
            );

            Material::firstOrCreate(
                ['class_subject_teacher_id' => $cstRecord->id, 'title' => 'Materi Pengantar Pembelajaran'],
                [
                    'material_category_id' => $cat->id,
                    'content' => '<p>Silakan pelajari materi berikut yang berkaitan dengan dasar-dasar topik ini. Anda juga bisa menonton video referensi di YouTube.</p>',
                    'status' => 'published',
                    'published_at' => Carbon::now()->subDays(2),
                    'created_by' => $cstRecord->teacher->user_id,
                ]
            );

            Assignment::firstOrCreate(
                ['class_subject_teacher_id' => $cstRecord->id, 'title' => 'Tugas Mandiri 1'],
                [
                    'instructions' => '<p>Kerjakan soal latihan di halaman 15. Kumpulkan dalam bentuk PDF.</p>',
                    'due_date' => Carbon::now()->addDays(3),
                    'max_score' => 100,
                    'allow_late_submission' => true,
                ]
            );

            $bank = QuestionBank::firstOrCreate(
                ['subject_id' => $cstRecord->subject_id, 'name' => 'Kumpulan Soal Ulangan Harian 1'],
                [
                    'created_by' => $cstRecord->teacher->user_id,
                ]
            );

            $q = \App\Models\Question::firstOrCreate(
                ['question_bank_id' => $bank->id, 'content' => '<p>Manakah dari berikut ini yang merupakan contoh kalimat yang benar?</p>'],
                [
                    'type' => 'single_choice',
                    'difficulty' => 'mudah',
                    'score_default' => 50,
                ]
            );

            $options = ['A', 'B', 'C', 'D'];
            foreach ($options as $idx => $opt) {
                \App\Models\QuestionOption::firstOrCreate(
                    ['question_id' => $q->id, 'content' => $opt],
                    ['is_correct' => $opt === 'A', 'order' => $idx + 1]
                );
            }
        }

        // 11. Finance (BillingType & Bill)
        $bt = BillingType::firstOrCreate(
            ['name' => 'SPP Bulanan'], 
            ['amount' => 500000, 'is_recurring' => true, 'due_date_day' => 10]
        );
        foreach ($students as $student) {
            Bill::firstOrCreate(
                ['student_id' => $student->id, 'billing_type_id' => $bt->id, 'academic_year_id' => $activeYear->id, 'period' => '2026-08'],
                [
                    'amount' => $bt->amount,
                    'due_date' => Carbon::create(2026, 8, 10),
                    'status' => array_rand(array_flip(['unpaid', 'paid'])),
                ]
            );
        }
    }
}
