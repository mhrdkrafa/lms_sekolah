<?php

namespace App\Filament\Imports;

use App\Models\Question;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class QuestionImporter extends Importer
{
    protected static ?string $model = Question::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('type')
                ->requiredMapping()
                ->rules(['required']),
            ImportColumn::make('content')
                ->requiredMapping()
                ->rules(['required']),
            ImportColumn::make('difficulty')
                ->requiredMapping()
                ->rules(['required']),
            ImportColumn::make('score_default')
                ->requiredMapping()
                ->numeric()
                ->rules(['required', 'numeric']),
            ImportColumn::make('explanation'),
            
            // Custom columns for options
            ImportColumn::make('option_a'),
            ImportColumn::make('option_b'),
            ImportColumn::make('option_c'),
            ImportColumn::make('option_d'),
            ImportColumn::make('option_e'),
            ImportColumn::make('correct_answer')
                ->rules(['nullable', 'string']),
        ];
    }

    public function resolveRecord(): Question
    {
        return new Question();
    }

    protected function beforeSave(): void
    {
        if (isset($this->options['question_bank_id'])) {
            $this->record->question_bank_id = $this->options['question_bank_id'];
        }
    }

    protected function afterSave(): void
    {
        // Handle options
        if (in_array($this->record->type, ['single_choice', 'multi_choice'])) {
            $options = [
                'A' => $this->data['option_a'] ?? null,
                'B' => $this->data['option_b'] ?? null,
                'C' => $this->data['option_c'] ?? null,
                'D' => $this->data['option_d'] ?? null,
                'E' => $this->data['option_e'] ?? null,
            ];
            
            $correctAnswers = array_map('trim', explode(',', strtoupper($this->data['correct_answer'] ?? '')));

            $order = 1;
            foreach ($options as $key => $content) {
                if (!empty($content)) {
                    \App\Models\QuestionOption::create([
                        'question_id' => $this->record->id,
                        'content' => $content,
                        'is_correct' => in_array($key, $correctAnswers),
                        'order' => $order++,
                    ]);
                }
            }
        } elseif ($this->record->type === 'true_false') {
            $isTrueCorrect = strtoupper($this->data['correct_answer'] ?? '') === 'BENAR';
            
            \App\Models\QuestionOption::create([
                'question_id' => $this->record->id,
                'content' => 'Benar',
                'is_correct' => $isTrueCorrect,
                'order' => 1,
            ]);
            \App\Models\QuestionOption::create([
                'question_id' => $this->record->id,
                'content' => 'Salah',
                'is_correct' => !$isTrueCorrect,
                'order' => 2,
            ]);
        }
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your question import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
