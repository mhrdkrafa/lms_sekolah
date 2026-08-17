<?php

namespace App\Filament\Resources\ClassSubjectTeachers\Pages;

use App\Filament\Resources\ClassSubjectTeachers\ClassSubjectTeacherResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewClassSubjectTeacher extends ViewRecord
{
    protected static string $resource = ClassSubjectTeacherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
