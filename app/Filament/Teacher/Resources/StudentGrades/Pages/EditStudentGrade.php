<?php

namespace App\Filament\Teacher\Resources\StudentGrades\Pages;

use App\Filament\Teacher\Resources\StudentGrades\StudentGradeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStudentGrade extends EditRecord
{
    protected static string $resource = StudentGradeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
