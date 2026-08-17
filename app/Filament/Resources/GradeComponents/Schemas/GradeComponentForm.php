<?php

namespace App\Filament\Resources\GradeComponents\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GradeComponentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Komponen')
                    ->placeholder('Misal: Ujian Tengah Semester')
                    ->required(),
                TextInput::make('code')
                    ->label('Kode Komponen')
                    ->placeholder('Misal: UTS')
                    ->unique(ignoreRecord: true)
                    ->required(),
            ]);
    }
}
