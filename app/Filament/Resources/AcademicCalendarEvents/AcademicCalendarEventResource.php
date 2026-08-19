<?php

namespace App\Filament\Resources\AcademicCalendarEvents;

use App\Filament\Resources\AcademicCalendarEvents\Pages\CreateAcademicCalendarEvent;
use App\Filament\Resources\AcademicCalendarEvents\Pages\EditAcademicCalendarEvent;
use App\Filament\Resources\AcademicCalendarEvents\Pages\ListAcademicCalendarEvents;
use App\Filament\Resources\AcademicCalendarEvents\Pages\ViewAcademicCalendarEvent;
use App\Filament\Resources\AcademicCalendarEvents\Schemas\AcademicCalendarEventForm;
use App\Filament\Resources\AcademicCalendarEvents\Schemas\AcademicCalendarEventInfolist;
use App\Filament\Resources\AcademicCalendarEvents\Tables\AcademicCalendarEventsTable;
use App\Models\AcademicCalendarEvent;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AcademicCalendarEventResource extends Resource
{
    protected static ?string $model = AcademicCalendarEvent::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendar;

    protected static ?string $navigationLabel = 'Agenda Kalender';

    protected static \UnitEnum|string|null $navigationGroup = 'Informasi Publik';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return AcademicCalendarEventForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AcademicCalendarEventInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcademicCalendarEventsTable::configure($table);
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
            'index' => ListAcademicCalendarEvents::route('/'),
            'create' => CreateAcademicCalendarEvent::route('/create'),
            'view' => ViewAcademicCalendarEvent::route('/{record}'),
            'edit' => EditAcademicCalendarEvent::route('/{record}/edit'),
        ];
    }
}
