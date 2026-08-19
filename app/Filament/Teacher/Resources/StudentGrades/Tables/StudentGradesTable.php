<?php

namespace App\Filament\Teacher\Resources\StudentGrades\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StudentGradesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {
                return $query->with(['student.user', 'classSubjectTeacher.subject', 'classSubjectTeacher.classroom', 'gradeComponent', 'inputBy']);
            })
            ->columns([
                TextColumn::make('student.user.name')
                    ->label('Siswa')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('classSubjectTeacher.subject.name')
                    ->label('Mata Pelajaran')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('classSubjectTeacher.classroom.name')
                    ->label('Kelas')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('gradeComponent.name')
                    ->label('Komponen')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('score')
                    ->label('Nilai')
                    ->numeric(2)
                    ->sortable(),
                TextColumn::make('source_type')
                    ->label('Sumber')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'manual' => 'Manual',
                        'assignment' => 'Tugas',
                        'exam' => 'Ujian',
                        default => 'Manual',
                    }),
                TextColumn::make('inputBy.name')
                    ->label('Diinput Oleh')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('class_subject_teacher_id')
                    ->label('Kelas & Mapel')
                    ->options(function () {
                        $teacherId = \Illuminate\Support\Facades\Auth::user()->teacher?->id ?? null;
                        return \App\Models\ClassSubjectTeacher::with(['classroom', 'subject'])
                            ->where('teacher_id', $teacherId)
                            ->get()
                            ->mapWithKeys(fn ($item) => [$item->id => $item->classroom->name . ' - ' . $item->subject->name]);
                    }),
                \Filament\Tables\Filters\SelectFilter::make('grade_component_id')
                    ->label('Komponen')
                    ->relationship('gradeComponent', 'name'),
            ])
            ->headerActions([
                \Filament\Actions\Action::make('tarik_tugas')
                    ->label('Tarik Nilai Tugas')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('warning')
                    ->action(function () {
                        $teacherId = \Illuminate\Support\Facades\Auth::user()->teacher?->id ?? null;
                        if (!$teacherId) return;

                        // Cari komponen tugas
                        $tugasComponent = \App\Models\GradeComponent::where('code', 'like', '%TUGAS%')->first();
                        if (!$tugasComponent) {
                            \Filament\Notifications\Notification::make()->title('Komponen Nilai Tugas belum disetting Admin')->danger()->send();
                            return;
                        }

                        // Cari semua submission tugas dari mapel guru ini
                        $submissions = \App\Models\AssignmentSubmission::with(['assignment', 'student.classrooms'])->whereHas('assignment', function ($q) use ($teacherId) {
                            $q->where('teacher_id', $teacherId);
                        })->whereNotNull('score')->get();

                        $count = 0;
                        foreach ($submissions as $sub) {
                            $cst = \App\Models\ClassSubjectTeacher::where('teacher_id', $teacherId)
                                ->where('subject_id', $sub->assignment->subject_id)
                                ->where('classroom_id', $sub->student->classrooms()->first()->id ?? 0)
                                ->first();

                            if ($cst) {
                                \App\Models\StudentGrade::updateOrCreate(
                                    [
                                        'student_id' => $sub->student_id,
                                        'class_subject_teacher_id' => $cst->id,
                                        'grade_component_id' => $tugasComponent->id,
                                        'source_type' => 'assignment',
                                        'source_id' => $sub->assignment_id,
                                    ],
                                    [
                                        'score' => $sub->score,
                                        'note' => 'Auto-pull dari Tugas: ' . $sub->assignment->title,
                                        'input_by' => \Illuminate\Support\Facades\Auth::id(),
                                    ]
                                );
                                $count++;
                            }
                        }
                        \Filament\Notifications\Notification::make()->title("Berhasil menarik $count nilai tugas")->success()->send();
                    }),
                \Filament\Actions\Action::make('tarik_ujian')
                    ->label('Tarik Nilai Ujian')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function () {
                        $teacherId = \Illuminate\Support\Facades\Auth::user()->teacher?->id ?? null;
                        if (!$teacherId) return;

                        // Asumsi Exam terhubung ke subject
                        $exams = \App\Models\Exam::where('created_by', \Illuminate\Support\Facades\Auth::id())->pluck('id');
                        
                        $sessions = \App\Models\ExamSession::with(['exam', 'student.classrooms'])->whereIn('exam_id', $exams)->where('status', 'finished')->get();
                        
                        $count = 0;
                        foreach ($sessions as $session) {
                            $exam = $session->exam;
                            $cst = \App\Models\ClassSubjectTeacher::where('teacher_id', $teacherId)
                                ->where('subject_id', $exam->subject_id)
                                ->where('classroom_id', $session->student->classrooms()->first()->id ?? 0)
                                ->first();

                            // Cari komponen UTS atau UAS berdasarkan tipe ujian
                            $compCode = $exam->type === 'uts' ? 'UTS' : ($exam->type === 'uas' ? 'UAS' : 'KUIS');
                            $component = \App\Models\GradeComponent::where('code', 'like', "%$compCode%")->first();
                            
                            if ($cst && $component && $session->score !== null) {
                                \App\Models\StudentGrade::updateOrCreate(
                                    [
                                        'student_id' => $session->student_id,
                                        'class_subject_teacher_id' => $cst->id,
                                        'grade_component_id' => $component->id,
                                        'source_type' => 'exam',
                                        'source_id' => $exam->id,
                                    ],
                                    [
                                        'score' => $session->score,
                                        'note' => 'Auto-pull dari Ujian: ' . $exam->title,
                                        'input_by' => \Illuminate\Support\Facades\Auth::id(),
                                    ]
                                );
                                $count++;
                            }
                        }
                        \Filament\Notifications\Notification::make()->title("Berhasil menarik $count nilai ujian")->success()->send();
                    }),
                \Filament\Actions\CreateAction::make()->label('Input Manual'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

