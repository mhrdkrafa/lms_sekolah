<?php

namespace App\Filament\Student\Resources\ReportCards;

use App\Filament\Student\Resources\ReportCards\Pages\CreateReportCard;
use App\Filament\Student\Resources\ReportCards\Pages\EditReportCard;
use App\Filament\Student\Resources\ReportCards\Pages\ListReportCards;
use App\Filament\Student\Resources\ReportCards\Schemas\ReportCardForm;
use App\Filament\Student\Resources\ReportCards\Tables\ReportCardsTable;
use App\Models\ReportCard;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ReportCardResource extends Resource
{
    protected static ?string $model = ReportCard::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $navigationLabel = 'Rapor Saya';

    protected static ?string $modelLabel = 'Rapor';

    public static function form(Schema $schema): Schema
    {
        return ReportCardForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ReportCardsTable::configure($table);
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
            'index' => ListReportCards::route('/'),
            'create' => CreateReportCard::route('/create'),
            'edit' => EditReportCard::route('/{record}/edit'),
        ];
    }
}
