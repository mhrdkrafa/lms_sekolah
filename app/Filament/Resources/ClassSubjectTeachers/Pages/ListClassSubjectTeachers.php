<?php

namespace App\Filament\Resources\ClassSubjectTeachers\Pages;

use App\Filament\Resources\ClassSubjectTeachers\ClassSubjectTeacherResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListClassSubjectTeachers extends ListRecords
{
    protected static string $resource = ClassSubjectTeacherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
