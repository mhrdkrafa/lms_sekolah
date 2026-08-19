<?php

namespace App\Filament\Resources\Announcements\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\RichEditor;

class AnnouncementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Detail Pengumuman')
                ->schema([
                    TextInput::make('title')
                        ->label('Judul')
                        ->required()
                        ->maxLength(255),
                    
                    Select::make('target_type')
                        ->label('Target Penerima')
                        ->options([
                            'all' => 'Semua Pengguna',
                            'role' => 'Berdasarkan Peran (Role)',
                            'grade_level' => 'Tingkat Kelas',
                            'classroom' => 'Rombongan Belajar (Kelas)',
                        ])
                        ->required()
                        ->default('all')
                        ->live(),

                    Select::make('target_id')
                        ->label('Spesifik Target')
                        ->options(function (callable $get) {
                            $type = $get('target_type');
                            if ($type === 'role') {
                                return \Spatie\Permission\Models\Role::pluck('name', 'id');
                            }
                            if ($type === 'grade_level') {
                                return \App\Models\GradeLevel::pluck('name', 'id');
                            }
                            if ($type === 'classroom') {
                                return \App\Models\Classroom::pluck('name', 'id');
                            }
                            return [];
                        })
                        ->visible(fn (callable $get) => $get('target_type') !== 'all')
                        ->required(fn (callable $get) => $get('target_type') !== 'all'),
                        
                    Toggle::make('is_published')
                        ->label('Publikasikan')
                        ->default(true),
                ])->columns(2),

            Section::make('Konten Pengumuman')
                ->schema([
                    RichEditor::make('content')
                        ->label('')
                        ->required()
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
