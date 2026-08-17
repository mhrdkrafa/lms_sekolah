<?php

namespace App\Filament\Resources\ClassSubjectTeachers;

use App\Filament\Resources\ClassSubjectTeachers\Pages\CreateClassSubjectTeacher;
use App\Filament\Resources\ClassSubjectTeachers\Pages\EditClassSubjectTeacher;
use App\Filament\Resources\ClassSubjectTeachers\Pages\ListClassSubjectTeachers;
use App\Filament\Resources\ClassSubjectTeachers\Pages\ViewClassSubjectTeacher;
use App\Filament\Resources\ClassSubjectTeachers\Schemas\ClassSubjectTeacherForm;
use App\Filament\Resources\ClassSubjectTeachers\Schemas\ClassSubjectTeacherInfolist;
use App\Filament\Resources\ClassSubjectTeachers\Tables\ClassSubjectTeachersTable;
use App\Models\ClassSubjectTeacher;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ClassSubjectTeacherResource extends Resource
{
    protected static ?string $model = ClassSubjectTeacher::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Penugasan Mengajar';

    protected static \UnitEnum|string|null $navigationGroup = 'Manajemen Akademik';

    public static function form(Schema $schema): Schema
    {
        return ClassSubjectTeacherForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ClassSubjectTeacherInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClassSubjectTeachersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClassSubjectTeachers::route('/'),
            'create' => CreateClassSubjectTeacher::route('/create'),
            'view' => ViewClassSubjectTeacher::route('/{record}'),
            'edit' => EditClassSubjectTeacher::route('/{record}/edit'),
        ];
    }
}
