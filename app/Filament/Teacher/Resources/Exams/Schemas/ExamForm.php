<?php

namespace App\Filament\Teacher\Resources\Exams\Schemas;

use App\Models\ClassSubjectTeacher;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ExamForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)->schema([
                    Section::make('Informasi Ujian')
                        ->columnSpan(2)
                        ->columns(2)
                        ->schema([
                            TextInput::make('title')
                                ->label('Judul Ujian')
                                ->required()
                                ->maxLength(255)
                                ->columnSpanFull(),

                            Select::make('class_subject_teacher_id')
                                ->label('Kelas & Mapel')
                                ->options(function () {
                                    $teacherId = auth()->user()->teacher->id;
                                    return ClassSubjectTeacher::with(['classroom', 'subject'])
                                        ->where('teacher_id', $teacherId)
                                        ->get()
                                        ->mapWithKeys(function ($item) {
                                            return [$item->id => $item->classroom->name . ' - ' . $item->subject->name];
                                        });
                                })
                                ->required(),

                            Select::make('type')
                                ->label('Tipe Ujian')
                                ->options([
                                    'kuis' => 'Kuis',
                                    'ulangan_harian' => 'Ulangan Harian',
                                    'uts' => 'UTS',
                                    'uas' => 'UAS',
                                ])
                                ->required(),
                        ]),

                    Section::make('Konfigurasi Waktu & Status')
                        ->columnSpan(1)
                        ->schema([
                            Select::make('status')
                                ->label('Status Ujian')
                                ->options([
                                    'draft' => 'Draft',
                                    'published' => 'Dipublikasikan',
                                    'closed' => 'Ditutup',
                                ])
                                ->default('draft')
                                ->required(),

                            TextInput::make('duration_minutes')
                                ->label('Durasi (Menit)')
                                ->numeric()
                                ->required()
                                ->default(60),

                            DateTimePicker::make('start_time')
                                ->label('Waktu Mulai')
                                ->nullable(),

                            DateTimePicker::make('end_time')
                                ->label('Waktu Selesai')
                                ->nullable(),
                        ]),

                    Section::make('Aturan Tambahan')
                        ->columnSpanFull()
                        ->columns(4)
                        ->schema([
                            TextInput::make('max_attempts')
                                ->label('Maksimal Kesempatan')
                                ->numeric()
                                ->default(1)
                                ->required(),

                            TextInput::make('passing_score')
                                ->label('Nilai KKM (Opsional)')
                                ->numeric()
                                ->nullable(),

                            Toggle::make('randomize_questions')
                                ->label('Acak Urutan Soal')
                                ->default(true),

                            Toggle::make('randomize_options')
                                ->label('Acak Pilihan Jawaban')
                                ->default(true),
                        ]),

                    Section::make('Daftar Soal Ujian')
                        ->columnSpanFull()
                        ->schema([
                            Repeater::make('examQuestions')
                                ->relationship()
                                ->label('Pilih Soal')
                                ->schema([
                                    Select::make('question_id')
                                        ->label('Soal')
                                        ->relationship('question', 'content', fn ($query) => $query->whereHas('questionBank', function ($q) {
                                            $q->where('created_by', auth()->id());
                                        }))
                                        ->searchable()
                                        ->getOptionLabelFromRecordUsing(fn ($record) => strip_tags(substr($record->content, 0, 80)) . '...')
                                        ->required()
                                        ->columnSpan(3),
                                    TextInput::make('score')
                                        ->label('Override Skor (Opsional)')
                                        ->numeric()
                                        ->nullable()
                                        ->columnSpan(1),
                                ])
                                ->columns(4)
                                ->orderColumn('order')
                                ->defaultItems(0)
                        ]),
                ]),
            ]);
    }
}
