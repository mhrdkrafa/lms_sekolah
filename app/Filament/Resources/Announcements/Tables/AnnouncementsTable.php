<?php

namespace App\Filament\Resources\Announcements\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkActionGroup;

class AnnouncementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {
                return $query->with('creator');
            })
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable(),
                
                TextColumn::make('target_type')
                    ->label('Target')
                    ->formatStateUsing(function ($state, $record) {
                        static $roles = [];
                        static $gradeLevels = [];
                        static $classrooms = [];

                        if ($state === 'all') return 'Semua';
                        
                        if ($state === 'role') {
                            $roles[$record->target_id] ??= \Spatie\Permission\Models\Role::find($record->target_id)?->name;
                            return 'Role: ' . $roles[$record->target_id];
                        }
                        if ($state === 'grade_level') {
                            $gradeLevels[$record->target_id] ??= \App\Models\GradeLevel::find($record->target_id)?->name;
                            return 'Tingkat: ' . $gradeLevels[$record->target_id];
                        }
                        if ($state === 'classroom') {
                            $classrooms[$record->target_id] ??= \App\Models\Classroom::find($record->target_id)?->name;
                            return 'Kelas: ' . $classrooms[$record->target_id];
                        }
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

