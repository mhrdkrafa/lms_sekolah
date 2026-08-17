<?php

namespace App\Filament\Teacher\Resources\Classrooms;

use App\Filament\Teacher\Resources\Classrooms\Pages\ManageClassrooms;
use App\Models\Classroom;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ClassroomResource extends Resource
{
    protected static ?string $model = Classroom::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $navigationLabel = 'Kelas Saya';

    protected static ?string $modelLabel = 'Kelas';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        $teacherId = Auth::user()->teacher?->id ?? null;

        return parent::getEloquentQuery()
            ->where(function ($query) use ($teacherId) {
                $query->where('homeroom_teacher_id', $teacherId)
                    ->orWhereIn('id', function ($sub) use ($teacherId) {
                        $sub->select('classroom_id')
                            ->from('class_subject_teacher')
                            ->where('teacher_id', $teacherId);
                    });
            });
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama Kelas')->searchable(),
                TextColumn::make('capacity')->label('Kapasitas'),
            ])
            ->filters([])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageClassrooms::route('/'),
        ];
    }
}
