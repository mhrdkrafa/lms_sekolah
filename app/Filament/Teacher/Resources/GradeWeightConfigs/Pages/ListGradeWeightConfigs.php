<?php

namespace App\Filament\Teacher\Resources\GradeWeightConfigs\Pages;

use App\Filament\Teacher\Resources\GradeWeightConfigs\GradeWeightConfigResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGradeWeightConfigs extends ListRecords
{
    protected static string $resource = GradeWeightConfigResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
