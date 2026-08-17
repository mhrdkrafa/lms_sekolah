<?php

namespace App\Filament\Teacher\Resources\Assignments\RelationManagers;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class SubmissionsRelationManager extends RelationManager
{
    protected static string $relationship = 'submissions';

    protected static ?string $title = 'Pengumpulan Tugas';

    protected static ?string $modelLabel = 'Pengumpulan';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('score')
                    ->label('Nilai')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->maxValue(100),
                Textarea::make('feedback')
                    ->label('Feedback')
                    ->columnSpanFull(),
                Hidden::make('graded_by')
                    ->default(fn () => Auth::id()),
                Hidden::make('graded_at')
                    ->default(fn () => now()),
            ]);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Info Pengumpulan')
                    ->schema([
                        TextEntry::make('student.user.name')->label('Nama Siswa'),
                        TextEntry::make('submitted_at')->label('Waktu Kumpul')->dateTime(),
                        TextEntry::make('is_late')->label('Status')->formatStateUsing(fn ($state) => $state ? 'Terlambat' : 'Tepat Waktu')
                            ->color(fn ($state) => $state ? 'danger' : 'success'),
                        TextEntry::make('file_path')->label('File Jawaban')->formatStateUsing(fn ($state) => $state ? 'Ada Lampiran' : 'Tidak Ada'),
                    ])->columns(2),
                Section::make('Jawaban Teks')
                    ->schema([
                        TextEntry::make('content')
                            ->label('')
                            ->html()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {
                return $query->with('student.user');
            })
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('student.user.name')
                    ->label('Nama Siswa')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('submitted_at')
                    ->label('Dikumpulkan')
                    ->dateTime()
                    ->sortable(),
                IconColumn::make('is_late')
                    ->label('Terlambat')
                    ->boolean(),
                TextColumn::make('score')
                    ->label('Nilai')
                    ->sortable()
                    ->placeholder('Belum dinilai'),
            ])
            ->filters([])
            ->headerActions([])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->label('Beri Nilai')
                    ->icon('heroicon-o-check-badge'),
            ])
            ->toolbarActions([]);
    }
}
