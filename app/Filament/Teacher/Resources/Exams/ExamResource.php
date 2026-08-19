<?php

namespace App\Filament\Teacher\Resources\Exams;

use App\Filament\Teacher\Resources\Exams\Pages\CreateExam;
use App\Filament\Teacher\Resources\Exams\Pages\EditExam;
use App\Filament\Teacher\Resources\Exams\Pages\ListExams;
use App\Filament\Teacher\Resources\Exams\Schemas\ExamForm;
use App\Filament\Teacher\Resources\Exams\Tables\ExamsTable;
use App\Models\Exam;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ExamResource extends Resource
{
    protected static ?string $model = Exam::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedComputerDesktop;
    
    protected static ?string $navigationLabel = 'Sesi Ujian';

    protected static \UnitEnum|string|null $navigationGroup = 'Ujian & CBT';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return ExamForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ExamsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            \App\Filament\Teacher\Resources\Exams\RelationManagers\SessionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListExams::route('/'),
            'create' => CreateExam::route('/create'),
            'edit' => EditExam::route('/{record}/edit'),
            'report' => Pages\ReportExam::route('/{record}/report'),
        ];
    }
}
