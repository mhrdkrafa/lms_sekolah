<?php

namespace App\Filament\Resources\AcademicCalendarEvents\Pages;

use App\Filament\Resources\AcademicCalendarEvents\AcademicCalendarEventResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAcademicCalendarEvent extends EditRecord
{
    protected static string $resource = AcademicCalendarEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
