<?php

namespace App\Filament\Teacher\Resources\StudentAttitudes\Pages;

use App\Filament\Teacher\Resources\StudentAttitudes\StudentAttitudeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStudentAttitude extends EditRecord
{
    protected static string $resource = StudentAttitudeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
