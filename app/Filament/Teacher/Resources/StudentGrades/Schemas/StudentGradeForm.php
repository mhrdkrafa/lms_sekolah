<?php

namespace App\Filament\Teacher\Resources\StudentGrades\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class StudentGradeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')
                    ->label('Siswa')
                    ->relationship('student.user', 'name')
                    ->required()
                    ->searchable(),
                Select::make('class_subject_teacher_id')
                    ->label('Kelas & Mapel')
                    ->options(function () {
                        $teacherId = \Illuminate\Support\Facades\Auth::user()->teacher?->id ?? null;
                        return \App\Models\ClassSubjectTeacher::with(['classroom', 'subject'])
                            ->where('teacher_id', $teacherId)
                            ->get()
                            ->mapWithKeys(fn ($item) => [$item->id => $item->classroom->name . ' - ' . $item->subject->name]);
                    })
                    ->required(),
                Select::make('grade_component_id')
                    ->label('Komponen Nilai')
                    ->relationship('gradeComponent', 'name')
                    ->required(),
                Select::make('source_type')
                    ->label('Sumber Nilai')
                    ->options([
                        'manual' => 'Manual (Input Langsung)',
                        'assignment' => 'Tugas (Sistem)',
                        'exam' => 'Ujian (Sistem)',
                    ])
                    ->default('manual')
                    ->required(),
                TextInput::make('source_id')
                    ->label('ID Sumber (opsional)')
                    ->numeric()
                    ->visible(fn ($get) => in_array($get('source_type'), ['assignment', 'exam'])),
                TextInput::make('score')
                    ->label('Nilai')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100),
                Textarea::make('note')
                    ->label('Catatan / Keterangan')
                    ->columnSpanFull(),
                \Filament\Forms\Components\Hidden::make('input_by')
                    ->default(fn () => \Illuminate\Support\Facades\Auth::id()),
            ]);
    }
}
