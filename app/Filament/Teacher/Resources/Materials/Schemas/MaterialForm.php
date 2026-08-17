<?php

namespace App\Filament\Teacher\Resources\Materials\Schemas;

use App\Models\ClassSubjectTeacher;
use App\Models\MaterialCategory;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class MaterialForm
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

                Select::make('material_category_id')
                    ->label('Kategori Bab/Topik')
                    ->options(MaterialCategory::pluck('name', 'id'))
                    ->nullable()
                    ->createOptionForm([
                        TextInput::make('name')->required(),
                        Select::make('subject_id')
                            ->relationship('subject', 'name')
                            ->required(),
                    ]),

                TextInput::make('title')
                    ->label('Judul Materi')
                    ->required(),

                RichEditor::make('content')
                    ->label('Konten Materi')
                    ->required()
                    ->toolbarButtons([
                        'attachFiles', 'blockquote', 'bold', 'bulletList', 'codeBlock', 'h2', 'h3',
                        'italic', 'link', 'orderedList', 'redo', 'strike', 'underline', 'undo',
                    ])
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('materials')
                    ->columnSpanFull(),

                Select::make('status')
                    ->options(['draft' => 'Draft', 'published' => 'Published', 'scheduled' => 'Scheduled'])
                    ->default('draft')
                    ->required(),

                DateTimePicker::make('published_at')
                    ->label('Tanggal Publikasi')
                    ->nullable(),

                Hidden::make('created_by')
                    ->default(fn () => Auth::id()),
            ]);
    }
}
