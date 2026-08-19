<?php

namespace App\Filament\Student\Resources\Assignments;

use App\Filament\Student\Resources\Assignments\Pages\ManageAssignments;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class AssignmentResource extends Resource
{
    protected static ?string $model = Assignment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static \UnitEnum|string|null $navigationGroup = 'Pembelajaran';

    protected static ?int $navigationSort = 3;


    protected static ?string $navigationLabel = 'Tugas';

    protected static ?string $modelLabel = 'Tugas';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        $studentId = Auth::user()->student?->id ?? null;

        return parent::getEloquentQuery()
            ->with(['classSubjectTeacher.subject', 'submissions'])
            ->whereHas('classSubjectTeacher.classroom.students', function ($q) use ($studentId) {
                $q->where('students.id', $studentId);
            });
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Tugas')
                    ->schema([
                        TextEntry::make('title')->label('Judul'),
                        TextEntry::make('classSubjectTeacher.subject.name')->label('Mata Pelajaran'),
                        TextEntry::make('due_date')->label('Batas Waktu')->dateTime(),
                        TextEntry::make('max_score')->label('Skor Maksimal'),
                    ])->columns(2),
                Section::make('Instruksi')
                    ->schema([
                        TextEntry::make('instructions')
                            ->label('')
                            ->html()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('classSubjectTeacher.subject.name')->label('Mata Pelajaran')->sortable(),
                TextColumn::make('title')->label('Judul')->searchable(),
                TextColumn::make('due_date')->label('Batas Waktu')->dateTime()->sortable(),
                TextColumn::make('submissions.score')
                    ->label('Nilai')
                    ->state(function (Assignment $record) {
                        $studentId = Auth::user()->student?->id ?? null;
                        $submission = $record->submissions->where('student_id', $studentId)->first();

                        return $submission ? ($submission->score ?? 'Belum dinilai') : 'Belum mengumpulkan';
                    }),
            ])
            ->filters([])
            ->recordActions([
                ViewAction::make(),
                Action::make('submit')
                    ->label(function (Assignment $record) {
                        $studentId = Auth::user()->student?->id ?? null;
                        $hasSubmitted = $record->submissions->where('student_id', $studentId)->isNotEmpty();

                        return $hasSubmitted ? 'Edit Pengumpulan' : 'Kumpul Tugas';
                    })
                    ->icon('heroicon-o-arrow-up-tray')
                    ->color(function (Assignment $record) {
                        $studentId = Auth::user()->student?->id ?? null;

                        return $record->submissions->where('student_id', $studentId)->isNotEmpty() ? 'success' : 'primary';
                    })
                    ->form([
                        RichEditor::make('content')->label('Jawaban (Teks)'),
                        FileUpload::make('file_path')->label('File Jawaban')->directory('submissions'),
                    ])
                    ->fillForm(function (Assignment $record) {
                        $studentId = Auth::user()->student?->id ?? null;
                        $submission = $record->submissions->where('student_id', $studentId)->first();

                        return [
                            'content' => $submission?->content,
                            'file_path' => $submission?->file_path,
                        ];
                    })
                    ->action(function (Assignment $record, array $data) {
                        $studentId = Auth::user()->student?->id;
                        $isLate = now()->gt($record->due_date);

                        AssignmentSubmission::updateOrCreate(
                            ['assignment_id' => $record->id, 'student_id' => $studentId],
                            [
                                'content' => $data['content'] ?? null,
                                'file_path' => $data['file_path'] ?? null,
                                'submitted_at' => now(),
                                'is_late' => $isLate,
                            ]
                        );
                    })
                    ->disabled(fn (Assignment $record) => ! $record->allow_late_submission && now()->gt($record->due_date)),
            ])
            ->toolbarActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAssignments::route('/'),
        ];
    }
}

