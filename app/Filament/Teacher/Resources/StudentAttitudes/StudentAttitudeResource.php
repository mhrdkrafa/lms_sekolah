<?php

namespace App\Filament\Teacher\Resources\StudentAttitudes;

use App\Filament\Teacher\Resources\StudentAttitudes\Pages\CreateStudentAttitude;
use App\Filament\Teacher\Resources\StudentAttitudes\Pages\EditStudentAttitude;
use App\Filament\Teacher\Resources\StudentAttitudes\Pages\ListStudentAttitudes;
use App\Filament\Teacher\Resources\StudentAttitudes\Schemas\StudentAttitudeForm;
use App\Filament\Teacher\Resources\StudentAttitudes\Tables\StudentAttitudesTable;
use App\Models\StudentAttitude;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class StudentAttitudeResource extends Resource
{
    protected static ?string $model = StudentAttitude::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static ?string $navigationLabel = 'Nilai Sikap';

    protected static ?string $modelLabel = 'Nilai Sikap';

    public static function form(Schema $schema): Schema
    {
        return StudentAttitudeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentAttitudesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStudentAttitudes::route('/'),
            'create' => CreateStudentAttitude::route('/create'),
            'edit' => EditStudentAttitude::route('/{record}/edit'),
        ];
    }
}
