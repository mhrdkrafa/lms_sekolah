<?php

namespace App\Filament\Teacher\Resources\GradeWeightConfigs\Pages;

use App\Filament\Teacher\Resources\GradeWeightConfigs\GradeWeightConfigResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGradeWeightConfig extends EditRecord
{
    protected static string $resource = GradeWeightConfigResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
