<?php

namespace App\Filament\Resources\Announcements\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\BulkActionGroup;

class AnnouncementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable(),
                
                TextColumn::make('target_type')
                    ->label('Target')
                    ->formatStateUsing(function ($state, $record) {
                        if ($state === 'all') return 'Semua';
                        if ($state === 'role') return 'Role: ' . \Spatie\Permission\Models\Role::find($record->target_id)?->name;
                        if ($state === 'grade_level') return 'Tingkat: ' . \App\Models\GradeLevel::find($record->target_id)?->name;
                        if ($state === 'classroom') return 'Kelas: ' . \App\Models\Classroom::find($record->target_id)?->name;
                        return $state;
                    })
                    ->badge(),
                
                IconColumn::make('is_published')
                    ->label('Status')
                    ->boolean(),
                
                TextColumn::make('creator.name')
                    ->label('Dibuat Oleh')
                    ->sortable(),
                    
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
