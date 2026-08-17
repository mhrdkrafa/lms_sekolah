<?php

namespace App\Filament\Teacher\Resources\Exams\RelationManagers;

use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Table;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ViewField;
use Filament\Support\Enums\MaxWidth;

class SessionsRelationManager extends RelationManager
{
    protected static string $relationship = 'sessions';
    protected static ?string $title = 'Sesi Ujian Siswa';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {
                return $query->with('student.user');
            })
            ->recordTitleAttribute('token')
            ->columns([
                TextColumn::make('student.user.name')
                    ->label('Nama Siswa')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'not_started' => 'gray',
                        'in_progress' => 'warning',
                        'submitted' => 'success',
                        'expired' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'not_started' => 'Belum Mulai',
                        'in_progress' => 'Sedang Mengerjakan',
                        'submitted' => 'Selesai',
                        'expired' => 'Habis Waktu',
                        default => $state,
                    }),
                TextColumn::make('total_score')
                    ->label('Total Nilai')
                    ->numeric(2)
                    ->sortable(),
                TextColumn::make('tab_switch_count')
                    ->label('Peringatan (Tab Switch)')
                    ->badge()
                    ->color(fn ($state) => $state > 0 ? 'danger' : 'success'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                Action::make('grade_essay')
                    ->label('Nilai Esai')
                    ->icon('heroicon-o-pencil-square')
                    ->color('warning')
                    ->visible(fn ($record) => $record->status === 'submitted' || $record->status === 'expired')
                    ->modalWidth(MaxWidth::ScreenLarge)
                    ->form(function ($record) {
                        $essayAnswers = $record->answers()->whereHas('question', function($q) {
                            $q->whereIn('type', ['essay', 'short_answer']);
                        })->with('question')->get();

                        if ($essayAnswers->isEmpty()) {
                            return [
                                \Filament\Forms\Components\Placeholder::make('info')
                                    ->label('Info')
                                    ->content('Tidak ada soal esai/isian singkat pada ujian ini.')
                            ];
                        }

                        $schema = [];
                        foreach ($essayAnswers as $index => $answer) {
                            $schema[] = \Filament\Forms\Components\Placeholder::make("question_{$answer->id}")
                                ->label('Soal ' . ($index + 1))
                                ->content(new \Illuminate\Support\HtmlString($answer->question->content));
                            
                            $schema[] = \Filament\Forms\Components\Placeholder::make("answer_{$answer->id}")
                                ->label('Jawaban Siswa')
                                ->content(new \Illuminate\Support\HtmlString('<strong>' . nl2br(htmlspecialchars($answer->answer_text ?? '-')) . '</strong>'));

                            $schema[] = TextInput::make("score_{$answer->id}")
                                ->label('Berikan Nilai')
                                ->numeric()
                                ->default($answer->score ?? 0)
                                ->maxValue($answer->question->score_default)
                                ->required();
                            
                            $schema[] = \Filament\Forms\Components\Section::make('')->schema([])->compact(); // Divider
                        }

                        return $schema;
                    })
                    ->action(function ($record, array $data) {
                        $essayAnswers = $record->answers()->whereHas('question', function($q) {
                            $q->whereIn('type', ['essay', 'short_answer']);
                        })->get();

                        if ($essayAnswers->isEmpty()) return;

                        $totalEssayScore = 0;
                        foreach ($essayAnswers as $answer) {
                            $score = $data["score_{$answer->id}"] ?? 0;
                            $answer->update([
                                'score' => $score,
                                'graded_by' => auth()->id(),
                                'graded_at' => now(),
                            ]);
                            $totalEssayScore += $score;
                        }

                        // Recalculate total score (objective + essay)
                        $objectiveScore = $record->answers()->whereHas('question', function($q) {
                            $q->whereIn('type', ['single_choice', 'multi_choice', 'true_false']);
                        })->sum('score');

                        $newTotal = $objectiveScore + $totalEssayScore;
                        $isPassed = null;
                        if ($record->exam->passing_score !== null) {
                            $isPassed = $newTotal >= $record->exam->passing_score;
                        }

                        $record->update([
                            'total_score' => $newTotal,
                            'is_passed' => $isPassed,
                        ]);
                    }),
                DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Tables\Actions\BulkActionGroup::make([
                    \Filament\Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
