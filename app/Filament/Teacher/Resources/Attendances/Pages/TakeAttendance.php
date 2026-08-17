<?php

namespace App\Filament\Teacher\Resources\Attendances\Pages;

use App\Filament\Teacher\Resources\Attendances\AttendanceResource;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\ClassSubjectTeacher;
use App\Models\Student;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Illuminate\Support\Facades\Auth;

class TakeAttendance extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string $resource = AttendanceResource::class;
    protected string $view = 'filament.teacher.resources.attendances.pages.take-attendance';
    protected static ?string $title = 'Absen Kelas';

    public ?array $data = [];
    public $students = [];
    public $attendances = [];

    public function mount(): void
    {
        $this->form->fill([
            'date' => now()->format('Y-m-d'),
        ]);
    }

    public function form(Form $form): Form
    {
        $teacherId = Auth::user()->teacher?->id ?? null;

        // Get Homeroom classes
        $homeroomClasses = Classroom::where('homeroom_teacher_id', $teacherId)
            ->whereHas('academicYear', fn($q) => $q->where('is_active', true))
            ->pluck('name', 'id')
            ->toArray();

        // Get Subject classes
        $subjectClasses = ClassSubjectTeacher::with(['classroom', 'subject'])
            ->where('teacher_id', $teacherId)
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->id => $item->classroom->name . ' - ' . $item->subject->name];
            })
            ->toArray();

        return $form
            ->schema([
                DatePicker::make('date')
                    ->label('Tanggal Presensi')
                    ->required()
                    ->default(now()),
                Select::make('attendance_type')
                    ->label('Tipe Presensi')
                    ->options([
                        'daily' => 'Harian (Wali Kelas)',
                        'subject' => 'Per Mata Pelajaran',
                    ])
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn () => $this->resetStudents()),
                Select::make('classroom_id')
                    ->label('Pilih Kelas (Wali Kelas)')
                    ->options($homeroomClasses)
                    ->visible(fn ($get) => $get('attendance_type') === 'daily')
                    ->required(fn ($get) => $get('attendance_type') === 'daily')
                    ->live()
                    ->afterStateUpdated(fn () => $this->loadStudents()),
                Select::make('class_subject_teacher_id')
                    ->label('Pilih Kelas & Mapel')
                    ->options($subjectClasses)
                    ->visible(fn ($get) => $get('attendance_type') === 'subject')
                    ->required(fn ($get) => $get('attendance_type') === 'subject')
                    ->live()
                    ->afterStateUpdated(fn () => $this->loadStudents()),
            ])
            ->statePath('data')
            ->columns(4);
    }

    public function resetStudents()
    {
        $this->students = [];
        $this->attendances = [];
    }

    public function loadStudents()
    {
        $data = $this->form->getState();
        $classroomId = null;
        $cstId = null;

        if ($data['attendance_type'] === 'daily') {
            $classroomId = $data['classroom_id'];
        } elseif ($data['attendance_type'] === 'subject' && !empty($data['class_subject_teacher_id'])) {
            $cstId = $data['class_subject_teacher_id'];
            $cst = ClassSubjectTeacher::find($cstId);
            $classroomId = $cst ? $cst->classroom_id : null;
        }

        if (!$classroomId) {
            $this->resetStudents();
            return;
        }

        // Get students in this classroom
        $this->students = Student::whereHas('classrooms', function ($q) use ($classroomId) {
            $q->where('classrooms.id', $classroomId);
        })->with('user')->get();

        // Check for existing attendances
        $date = $data['date'];
        $existing = Attendance::where('classroom_id', $classroomId)
            ->where('date', $date);
            
        if ($cstId) {
            $existing->where('class_subject_teacher_id', $cstId);
        } else {
            $existing->whereNull('class_subject_teacher_id');
        }
        
        $existing = $existing->get()->keyBy('student_id');

        $this->attendances = [];
        foreach ($this->students as $student) {
            $this->attendances[$student->id] = [
                'status' => $existing->has($student->id) ? $existing[$student->id]->status : 'hadir',
                'note' => $existing->has($student->id) ? $existing[$student->id]->note : '',
            ];
        }
    }

    public function saveAttendances()
    {
        $data = $this->form->getState();
        $classroomId = null;
        $cstId = null;

        if ($data['attendance_type'] === 'daily') {
            $classroomId = $data['classroom_id'];
        } else {
            $cstId = $data['class_subject_teacher_id'];
            $cst = ClassSubjectTeacher::find($cstId);
            $classroomId = $cst ? $cst->classroom_id : null;
        }

        if (!$classroomId) return;

        foreach ($this->attendances as $studentId => $att) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'classroom_id' => $classroomId,
                    'class_subject_teacher_id' => $cstId,
                    'date' => $data['date'],
                ],
                [
                    'status' => $att['status'],
                    'note' => $att['note'],
                    'recorded_by' => Auth::id(),
                ]
            );
        }

        Notification::make()
            ->title('Presensi berhasil disimpan')
            ->success()
            ->send();
    }
}
