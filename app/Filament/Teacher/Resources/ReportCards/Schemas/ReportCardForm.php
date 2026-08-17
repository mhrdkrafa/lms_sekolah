<?php

namespace App\Filament\Teacher\Resources\ReportCards\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ReportCardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('student_id')
                    ->required()
                    ->numeric(),
                TextInput::make('semester_id')
                    ->required()
                    ->numeric(),
                TextInput::make('classroom_id')
                    ->required()
                    ->numeric(),
                TextInput::make('pdf_path'),
                TextInput::make('attendance_summary'),
                TextInput::make('rank_in_class')
                    ->numeric(),
                Select::make('status')
                    ->options(['draft' => 'Draft', 'final' => 'Final'])
                    ->default('draft')
                    ->required(),
                DateTimePicker::make('generated_at'),
                TextInput::make('finalized_by')
                    ->numeric(),
            ]);
    }
}
