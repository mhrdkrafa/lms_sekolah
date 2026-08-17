<?php

namespace App\Filament\Teacher\Resources\StudentAttitudes\Pages;

use App\Filament\Teacher\Resources\StudentAttitudes\StudentAttitudeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudentAttitudes extends ListRecords
{
    protected static string $resource = StudentAttitudeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
