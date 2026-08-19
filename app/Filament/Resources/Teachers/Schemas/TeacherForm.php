<?php

namespace App\Filament\Resources\Teachers\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TeacherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Akun Pengguna')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required(),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->unique('users', 'email'),
                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->required()
                            ->revealable(),
                    ])
                    ->createOptionUsing(function (array $data) {
                        $data['password'] = \Illuminate\Support\Facades\Hash::make($data['password']);
                        $user = \App\Models\User::create($data);
                        $user->assignRole('teacher');
                        return $user->getKey();
                    })
                    ->required(),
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
