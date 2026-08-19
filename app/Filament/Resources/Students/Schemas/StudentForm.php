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
                        $user->assignRole('student');
                        return $user->getKey();
                    })
                    ->required(),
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
