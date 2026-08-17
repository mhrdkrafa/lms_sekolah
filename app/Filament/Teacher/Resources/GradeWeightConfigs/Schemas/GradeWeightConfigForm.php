<?php

namespace App\Filament\Teacher\Resources\GradeWeightConfigs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GradeWeightConfigForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Forms\Components\Select::make('subject_id')
                    ->label('Mata Pelajaran')
                    ->relationship('subject', 'name')
                    ->required(),
                \Filament\Forms\Components\Select::make('semester_id')
                    ->label('Semester')
                    ->relationship('semester', 'name')
                    ->required(),
                \Filament\Forms\Components\Select::make('grade_component_id')
                    ->label('Komponen Nilai')
                    ->relationship('gradeComponent', 'name')
                    ->required(),
                TextInput::make('weight_percentage')
                    ->label('Bobot (%)')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(100),
            ]);
    }
}
