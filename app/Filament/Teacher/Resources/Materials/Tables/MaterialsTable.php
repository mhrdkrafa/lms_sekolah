<?php

namespace App\Filament\Teacher\Resources\Materials\Tables;

use App\Models\ClassSubjectTeacher;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ForceDeleteBulkAction;
use Filament\Tables\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class MaterialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $teacherId = Auth::user()->teacher?->id ?? null;

                return $query->with(['classSubjectTeacher.classroom', 'classSubjectTeacher.subject', 'materialCategory'])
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
                TextColumn::make('materialCategory.name')
                    ->label('Kategori')
                    ->sortable(),
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'danger' => 'draft',
                        'success' => 'published',
                        'warning' => 'scheduled',
                    ]),
                TextColumn::make('published_at')
                    ->label('Dipublikasi Pada')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'scheduled' => 'Scheduled',
                    ]),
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
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
