<?php

namespace App\Filament\Teacher\Resources\QuestionBanks\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Hidden;

class QuestionBankForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label('Nama Bank Soal'),
                Select::make('subject_id')
                    ->label('Mata Pelajaran')
                    ->options(function () {
                        $teacherId = auth()->user()->teacher?->id;
                        if (!$teacherId) {
                            return \App\Models\Subject::pluck('name', 'id');
                        }
                        return \App\Models\ClassSubjectTeacher::with('subject')
                            ->where('teacher_id', $teacherId)
                            ->get()
                            ->pluck('subject.name', 'subject_id')
                            ->unique();
                    })
                    ->required(),
                Hidden::make('created_by')
                    ->default(fn () => auth()->id()),
            ]);
    }
}
