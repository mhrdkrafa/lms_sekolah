<?php

namespace App\Filament\Teacher\Resources\StudentAttitudes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class StudentAttitudeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\Select::make('student_id')
                    ->label('Siswa')
                    ->options(function () {
                        $teacherId = \Illuminate\Support\Facades\Auth::user()->teacher?->id ?? null;
                        return \App\Models\Student::whereHas('classrooms', function ($q) use ($teacherId) {
                            $q->where('homeroom_teacher_id', $teacherId);
                        })->with('user')->get()->pluck('user.name', 'id');
                    })
                    ->required()
                    ->searchable(),
                \Filament\Forms\Components\Select::make('semester_id')
                    ->label('Semester')
                    ->relationship('semester', 'name')
                    ->required(),
                \Filament\Forms\Components\Select::make('spiritual_score')
                    ->label('Sikap Spiritual')
                    ->options(['A' => 'Sangat Baik (A)', 'B' => 'Baik (B)', 'C' => 'Cukup (C)', 'D' => 'Kurang (D)']),
                \Filament\Forms\Components\Select::make('social_score')
                    ->label('Sikap Sosial')
                    ->options(['A' => 'Sangat Baik (A)', 'B' => 'Baik (B)', 'C' => 'Cukup (C)', 'D' => 'Kurang (D)']),
                Textarea::make('homeroom_note')
                    ->label('Catatan Wali Kelas')
                    ->columnSpanFull(),
                \Filament\Forms\Components\Hidden::make('input_by')
                    ->default(fn () => \Illuminate\Support\Facades\Auth::user()->teacher?->id ?? null),
            ]);
    }
}
