<?php

namespace App\Filament\Student\Resources\Exams\Tables;

use App\Models\AcademicYear;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action;

class ExamsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {
                $studentId = auth()->user()->student->id;
                
                // Ambil kelas aktif siswa
                $activeAcademicYear = AcademicYear::where('is_active', true)->first();
                if (!$activeAcademicYear) {
                    return $query->where('id', 0); // tidak ada ujian jika tidak ada tahun ajaran aktif
                }

                $activeSemester = $activeAcademicYear->semesters()->where('is_active', true)->first();
                if (!$activeSemester) {
                    return $query->where('id', 0);
                }

                $classroomIds = \App\Models\ClassroomStudent::where('student_id', $studentId)
                    ->where('academic_year_id', $activeAcademicYear->id)
                    ->pluck('classroom_id');

                return $query->with(['classSubjectTeacher.subject', 'classSubjectTeacher.classroom', 'sessions' => function($q) use ($studentId) {
                    $q->where('student_id', $studentId);
                }])->whereHas('classSubjectTeacher', function ($q) use ($classroomIds) {
                    $q->whereIn('classroom_id', $classroomIds);
                })->whereIn('status', ['published', 'closed']);
            })
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Ujian')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('classSubjectTeacher.subject.name')
                    ->label('Mata Pelajaran')
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'kuis' => 'Kuis',
                        'ulangan_harian' => 'Ulangan Harian',
                        'uts' => 'UTS',
                        'uas' => 'UAS',
                        default => $state,
                    }),
                TextColumn::make('start_time')
                    ->label('Mulai')
                    ->dateTime('d M Y, H:i'),
                TextColumn::make('end_time')
                    ->label('Selesai')
                    ->dateTime('d M Y, H:i'),
                TextColumn::make('duration_minutes')
                    ->label('Durasi')
                    ->formatStateUsing(fn ($state) => $state . ' Menit'),
                TextColumn::make('status_pengerjaan')
                    ->label('Status Anda')
                    ->badge()
                    ->state(function ($record) {
                        $studentId = auth()->user()->student->id;
                        $session = $record->sessions()->where('student_id', $studentId)->latest()->first();
                        
                        if (!$session) return 'Belum Dikerjakan';
                        if ($session->status === 'in_progress') return 'Sedang Mengerjakan';
                        if ($session->status === 'submitted') return 'Selesai';
                        if ($session->status === 'expired') return 'Waktu Habis';
                        return 'Belum Mulai';
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Belum Dikerjakan' => 'gray',
                        'Sedang Mengerjakan' => 'warning',
                        'Selesai', 'Waktu Habis' => 'success',
                        default => 'gray',
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                Action::make('take_exam')
                    ->label('Kerjakan')
                    ->icon('heroicon-o-play')
                    ->color('primary')
                    ->visible(function ($record) {
                        // Cek waktu
                        $now = now();
                        if ($record->status !== 'published') return false;
                        if ($record->start_time && $now->lt($record->start_time)) return false;
                        if ($record->end_time && $now->gt($record->end_time)) return false;

                        // Cek attempt
                        $studentId = auth()->user()->student->id;
                        $session = $record->sessions()->where('student_id', $studentId)
                            ->whereIn('status', ['submitted', 'expired'])->count();
                        
                        return $session < $record->max_attempts;
                    })
                    ->action(function ($record) {
                        // Redirect to take exam page
                        return redirect()->route('filament.student.resources.exams.take', ['exam' => $record->id]);
                    }),
                Action::make('view_result')
                    ->label('Lihat Hasil')
                    ->icon('heroicon-o-eye')
                    ->color('success')
                    ->visible(function ($record) {
                        $studentId = auth()->user()->student->id;
                        $session = $record->sessions()->where('student_id', $studentId)->latest()->first();
                        return $session && in_array($session->status, ['submitted', 'expired']);
                    })
                    ->action(function ($record) {
                        return redirect()->route('filament.student.resources.exams.result', ['exam' => $record->id]);
                    }),
            ]);
    }
}
