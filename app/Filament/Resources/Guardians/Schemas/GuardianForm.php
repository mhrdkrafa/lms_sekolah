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
                \Filament\Forms\Components\Select::make('user_id')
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
                        $user->assignRole('parent');
                        return $user->getKey();
                    })
                    ->required(),
                TextInput::make('occupation'),
                TextInput::make('phone_alt')
                    ->tel(),
            ]);
    }
}
