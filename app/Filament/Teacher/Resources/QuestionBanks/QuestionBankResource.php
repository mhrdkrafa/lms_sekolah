<?php

namespace App\Filament\Teacher\Resources\QuestionBanks;

use App\Filament\Teacher\Resources\QuestionBanks\Pages\CreateQuestionBank;
use App\Filament\Teacher\Resources\QuestionBanks\Pages\EditQuestionBank;
use App\Filament\Teacher\Resources\QuestionBanks\Pages\ListQuestionBanks;
use App\Filament\Teacher\Resources\QuestionBanks\Schemas\QuestionBankForm;
use App\Filament\Teacher\Resources\QuestionBanks\Tables\QuestionBanksTable;
use App\Models\QuestionBank;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class QuestionBankResource extends Resource
{
    protected static ?string $model = QuestionBank::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCircleStack;

    protected static ?string $navigationLabel = 'Bank Soal';

    protected static \UnitEnum|string|null $navigationGroup = 'Ujian & CBT';

    protected static ?int $navigationSort = 1;


    public static function form(Schema $schema): Schema
    {
        return QuestionBankForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return QuestionBanksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Teacher\Resources\QuestionBanks\RelationManagers\QuestionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListQuestionBanks::route('/'),
            'create' => CreateQuestionBank::route('/create'),
            'edit' => EditQuestionBank::route('/{record}/edit'),
        ];
    }
}
