<?php

namespace App\Filament\Student\Resources\Attendances\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AttendancesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {
                $studentId = \Illuminate\Support\Facades\Auth::user()->student?->id ?? null;
                return $query->where('student_id', $studentId)
                             ->with(['classroom', 'classSubjectTeacher.subject']);
            })
            ->columns([
                TextColumn::make('date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'hadir' => 'success',
                        'izin' => 'info',
                        'sakit' => 'warning',
                        'alpha' => 'danger',
                        'terlambat' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('type')
                    ->label('Tipe Presensi')
                    ->getStateUsing(fn ($record) => $record->class_subject_teacher_id ? 'Mata Pelajaran' : 'Harian (Wali Kelas)')
                    ->badge()
                    ->color(fn (string $state) => $state === 'Mata Pelajaran' ? 'primary' : 'secondary'),
                TextColumn::make('classSubjectTeacher.subject.name')
                    ->label('Mata Pelajaran')
                    ->description(fn ($record) => $record->class_subject_teacher_id ? null : '-')
                    ->sortable(),
                TextColumn::make('note')
                    ->label('Catatan')
                    ->limit(30),
            ])
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'hadir' => 'Hadir',
                        'izin' => 'Izin',
                        'sakit' => 'Sakit',
                        'alpha' => 'Alpha',
                        'terlambat' => 'Terlambat',
                    ]),
                \Filament\Tables\Filters\Filter::make('date')
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('created_from')->label('Dari Tanggal'),
                        \Filament\Forms\Components\DatePicker::make('created_until')->label('Sampai Tanggal'),
                    ])
                    ->query(function (\Illuminate\Database\Eloquent\Builder $query, array $data): \Illuminate\Database\Eloquent\Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (\Illuminate\Database\Eloquent\Builder $query, $date): \Illuminate\Database\Eloquent\Builder => $query->whereDate('date', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (\Illuminate\Database\Eloquent\Builder $query, $date): \Illuminate\Database\Eloquent\Builder => $query->whereDate('date', '<=', $date),
                            );
                    })
            ])
            ->recordActions([
                // Readonly for students
            ])
            ->bulkActions([
                // Readonly for students
            ]);
    }
}
