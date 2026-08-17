<?php

namespace App\Filament\Teacher\Resources\QuestionBanks\RelationManagers;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    protected static ?string $title = 'Soal';
    protected static ?string $modelLabel = 'Soal';
    protected static ?string $pluralModelLabel = 'Daftar Soal';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type')
                    ->label('Tipe Soal')
                    ->options([
                        'single_choice' => 'Pilihan Ganda (Single)',
                        'multi_choice' => 'Pilihan Ganda (Multi)',
                        'true_false' => 'Benar / Salah',
                        'essay' => 'Esai',
                        'short_answer' => 'Isian Singkat',
                    ])
                    ->required()
                    ->live(),
                
                Select::make('difficulty')
                    ->label('Tingkat Kesulitan')
                    ->options([
                        'mudah' => 'Mudah',
                        'sedang' => 'Sedang',
                        'sulit' => 'Sulit',
                    ])
                    ->default('sedang')
                    ->required(),

                TextInput::make('score_default')
                    ->label('Skor Default')
                    ->numeric()
                    ->default(1)
                    ->required(),

                RichEditor::make('content')
                    ->label('Isi Soal')
                    ->disableToolbarButtons([
                        'attachFiles', // Kita hanya izinkan image, matikan default attachFiles
                    ])
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('questions')
                    ->required()
                    ->columnSpanFull(),

                Textarea::make('explanation')
                    ->label('Pembahasan (Opsional)')
                    ->columnSpanFull(),

                Repeater::make('options')
                    ->relationship()
                    ->label('Pilihan Jawaban')
                    ->schema([
                        TextInput::make('content')
                            ->label('Teks Pilihan')
                            ->required(),
                        Toggle::make('is_correct')
                            ->label('Kunci Jawaban?')
                            ->default(false),
                    ])
                    ->columns(2)
                    ->orderColumn('order')
                    ->defaultItems(0)
                    ->visible(fn ($get) => in_array($get('type'), ['single_choice', 'multi_choice', 'true_false']))
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('content')
            ->columns([
                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'single_choice' => 'PG',
                        'multi_choice' => 'PG Kompleks',
                        'true_false' => 'B/S',
                        'essay' => 'Esai',
                        'short_answer' => 'Isian',
                    }),
                TextColumn::make('content')
                    ->label('Cuplikan Soal')
                    ->html()
                    ->limit(50)
                    ->searchable(),
                TextColumn::make('difficulty')
                    ->label('Kesulitan'),
                TextColumn::make('score_default')
                    ->label('Skor'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                \Filament\Tables\Actions\ImportAction::make()
                    ->importer(\App\Filament\Imports\QuestionImporter::class),
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                \Filament\Tables\Actions\BulkActionGroup::make([
                    \Filament\Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
