<?php

namespace App\Filament\Resources\AcademicCalendarEvents\Pages;

use App\Filament\Resources\AcademicCalendarEvents\AcademicCalendarEventResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAcademicCalendarEvent extends ViewRecord
{
    protected static string $resource = AcademicCalendarEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
