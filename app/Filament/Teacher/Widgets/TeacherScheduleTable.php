<?php

namespace App\Filament\Teacher\Widgets;

use App\Models\Schedule;
use Carbon\Carbon;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class TeacherScheduleTable extends BaseWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $teacherId = Auth::user()->teacher?->id ?? null;
        $todayDayOfWeek = Carbon::now()->dayOfWeekIso;

        return $table
            ->query(
                Schedule::query()
                    ->with(['classSubjectTeacher.classroom', 'classSubjectTeacher.subject'])
                    ->whereHas('classSubjectTeacher', function (Builder $query) use ($teacherId) {
                        $query->where('teacher_id', $teacherId);
                    })
                    ->where('day_of_week', $todayDayOfWeek)
            )
            ->columns([
                Tables\Columns\TextColumn::make('start_time')->label('Mulai')->time('H:i'),
                Tables\Columns\TextColumn::make('end_time')->label('Selesai')->time('H:i'),
                Tables\Columns\TextColumn::make('classSubjectTeacher.classroom.name')->label('Kelas'),
                Tables\Columns\TextColumn::make('classSubjectTeacher.subject.name')->label('Mata Pelajaran'),
                Tables\Columns\TextColumn::make('room')->label('Ruang'),
            ])
            ->defaultSort('start_time', 'asc');
    }
}
