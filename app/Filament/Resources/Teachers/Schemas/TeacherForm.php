<?php

namespace App\Filament\Resources\Teachers\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TeacherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('nip'),
                Select::make('gender')
                    ->options(['L' => 'L', 'P' => 'P'])
                    ->required(),
                TextInput::make('birth_place'),
                DatePicker::make('birth_date'),
                Textarea::make('address')
                    ->columnSpanFull(),
                Select::make('employment_status')
                    ->options(['tetap' => 'Tetap', 'honorer' => 'Honorer', 'kontrak' => 'Kontrak'])
                    ->required(),
                DatePicker::make('joined_at'),
            ]);
    }
}
