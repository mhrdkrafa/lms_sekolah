<?php

namespace App\Filament\Teacher\Resources\StudentGrades\Pages;

use App\Filament\Teacher\Resources\StudentGrades\StudentGradeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStudentGrade extends CreateRecord
{
    protected static string $resource = StudentGradeResource::class;
}
