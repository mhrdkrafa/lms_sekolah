<?php

namespace App\Filament\Resources\Classrooms\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ClassroomForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('academic_year_id')
                    ->required()
                    ->numeric(),
                TextInput::make('grade_level_id')
                    ->required()
                    ->numeric(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('homeroom_teacher_id')
                    ->numeric(),
                TextInput::make('capacity')
                    ->numeric(),
            ]);
    }
}
