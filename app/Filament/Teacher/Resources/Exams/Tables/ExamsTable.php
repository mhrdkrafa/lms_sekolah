<?php

namespace App\Filament\Teacher\Resources\Exams\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

class ExamsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {
                return $query->with(['classSubjectTeacher.classroom', 'classSubjectTeacher.subject'])
                    ->whereHas('classSubjectTeacher', function ($q) {
                    $q->where('teacher_id', auth()->user()->teacher->id);
                });
            })
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Ujian')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('classSubjectTeacher.classroom.name')
                    ->label('Kelas')
                    ->sortable(),
                TextColumn::make('classSubjectTeacher.subject.name')
                    ->label('Mata Pelajaran')
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'kuis' => 'Kuis',
                        'ulangan_harian' => 'Ulangan Harian',
                        'uts' => 'UTS',
                        'uas' => 'UAS',
                        default => $state,
                    }),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'published' => 'success',
                        'closed' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                \Filament\Tables\Actions\Action::make('report')
                    ->label('Laporan')
                    ->icon('heroicon-o-chart-bar')
                    ->color('info')
                    ->url(fn (\App\Models\Exam $record) => \App\Filament\Teacher\Resources\Exams\ExamResource::getUrl('report', ['record' => $record])),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
