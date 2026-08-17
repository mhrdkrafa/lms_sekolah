<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('nis')
                    ->required(),
                TextInput::make('nisn'),
                Select::make('gender')
                    ->options(['L' => 'L', 'P' => 'P'])
                    ->required(),
                TextInput::make('birth_place'),
                DatePicker::make('birth_date'),
                Textarea::make('address')
                    ->columnSpanFull(),
                DatePicker::make('enrollment_date')
                    ->required(),
                Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'graduated' => 'Graduated',
                        'transferred' => 'Transferred',
                        'dropped_out' => 'Dropped out',
                    ])
                    ->default('active')
                    ->required(),
            ]);
    }
}
