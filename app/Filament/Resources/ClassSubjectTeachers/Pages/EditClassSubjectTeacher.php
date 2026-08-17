<?php

namespace App\Filament\Resources\ClassSubjectTeachers\Pages;

use App\Filament\Resources\ClassSubjectTeachers\ClassSubjectTeacherResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditClassSubjectTeacher extends EditRecord
{
    protected static string $resource = ClassSubjectTeacherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
