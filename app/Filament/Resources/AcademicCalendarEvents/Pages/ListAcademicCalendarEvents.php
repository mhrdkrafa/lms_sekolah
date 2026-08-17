<?php

namespace App\Filament\Resources\AcademicCalendarEvents\Pages;

use App\Filament\Resources\AcademicCalendarEvents\AcademicCalendarEventResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAcademicCalendarEvents extends ListRecords
{
    protected static string $resource = AcademicCalendarEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
