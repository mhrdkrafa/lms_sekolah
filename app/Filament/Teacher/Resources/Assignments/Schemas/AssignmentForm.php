<?php

namespace App\Filament\Teacher\Resources\Assignments\Schemas;

use App\Models\ClassSubjectTeacher;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class AssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('class_subject_teacher_id')
                    ->label('Kelas & Mata Pelajaran')
                    ->options(function () {
                        $teacherId = Auth::user()->teacher?->id ?? null;

                        return ClassSubjectTeacher::with(['classroom', 'subject'])
                            ->where('teacher_id', $teacherId)
                            ->get()
                            ->mapWithKeys(function ($cst) {
                                return [$cst->id => $cst->classroom->name.' - '.$cst->subject->name];
                            });
                    })
                    ->required(),

                TextInput::make('title')
                    ->label('Judul Tugas')
                    ->required(),

                RichEditor::make('instructions')
                    ->label('Instruksi Tugas')
                    ->required()
                    ->toolbarButtons([
                        'attachFiles', 'blockquote', 'bold', 'bulletList', 'codeBlock', 'h2', 'h3',
                        'italic', 'link', 'orderedList', 'redo', 'strike', 'underline', 'undo',
                    ])
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('assignments')
                    ->columnSpanFull(),

                TextInput::make('max_score')
                    ->label('Skor Maksimal')
                    ->required()
                    ->numeric()
                    ->default(100.0),

                DateTimePicker::make('due_date')
                    ->label('Batas Waktu (Tenggat)')
                    ->required(),

                Toggle::make('allow_late_submission')
                    ->label('Izinkan Pengumpulan Terlambat')
                    ->default(true)
                    ->required(),
            ]);
    }
}
