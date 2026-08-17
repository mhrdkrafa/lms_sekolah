<?php

namespace App\Filament\Teacher\Resources\Assignments\Tables;

use App\Models\ClassSubjectTeacher;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class AssignmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $teacherId = Auth::user()->teacher?->id ?? null;

                return $query->with(['classSubjectTeacher.classroom', 'classSubjectTeacher.subject'])
                    ->whereHas('classSubjectTeacher', function ($q) use ($teacherId) {
                    $q->where('teacher_id', $teacherId);
                });
            })
            ->columns([
                TextColumn::make('classSubjectTeacher.classroom.name')
                    ->label('Kelas')
                    ->sortable(),
                TextColumn::make('classSubjectTeacher.subject.name')
                    ->label('Mata Pelajaran')
                    ->sortable(),
                TextColumn::make('title')
                    ->label('Judul Tugas')
                    ->searchable(),
                TextColumn::make('max_score')
                    ->label('Skor Maksimal')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('due_date')
                    ->label('Batas Waktu')
                    ->dateTime()
                    ->sortable(),
                IconColumn::make('allow_late_submission')
                    ->label('Izinkan Terlambat')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('class_subject_teacher_id')
                    ->label('Kelas & Mapel')
                    ->options(function () {
                        $teacherId = Auth::user()->teacher?->id ?? null;

                        return ClassSubjectTeacher::with(['classroom', 'subject'])
                            ->where('teacher_id', $teacherId)
                            ->get()
                            ->mapWithKeys(function ($cst) {
                                return [$cst->id => $cst->classroom->name.' - '.$cst->subject->name];
                            });
                    }),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
