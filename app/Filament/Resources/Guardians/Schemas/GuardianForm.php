<?php

namespace App\Filament\Resources\Guardians\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GuardianForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                TextInput::make('occupation'),
                TextInput::make('phone_alt')
                    ->tel(),
            ]);
    }
}
