<?php

namespace App\Filament\Teacher\Resources\GradeWeightConfigs;

use App\Filament\Teacher\Resources\GradeWeightConfigs\Pages\CreateGradeWeightConfig;
use App\Filament\Teacher\Resources\GradeWeightConfigs\Pages\EditGradeWeightConfig;
use App\Filament\Teacher\Resources\GradeWeightConfigs\Pages\ListGradeWeightConfigs;
use App\Filament\Teacher\Resources\GradeWeightConfigs\Schemas\GradeWeightConfigForm;
use App\Filament\Teacher\Resources\GradeWeightConfigs\Tables\GradeWeightConfigsTable;
use App\Models\GradeWeightConfig;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GradeWeightConfigResource extends Resource
{
    protected static ?string $model = GradeWeightConfig::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected static ?string $navigationLabel = 'Bobot Nilai';

    protected static ?string $modelLabel = 'Konfigurasi Bobot Nilai';

    public static function form(Schema $schema): Schema
    {
        return GradeWeightConfigForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GradeWeightConfigsTable::configure($table);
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
            'index' => ListGradeWeightConfigs::route('/'),
            'create' => CreateGradeWeightConfig::route('/create'),
            'edit' => EditGradeWeightConfig::route('/{record}/edit'),
        ];
    }
}
