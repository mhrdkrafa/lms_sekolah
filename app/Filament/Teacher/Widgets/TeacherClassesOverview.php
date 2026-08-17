<?php

namespace App\Filament\Teacher\Widgets;

use App\Models\ClassSubjectTeacher;
use App\Models\Schedule;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class TeacherClassesOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $teacherId = Auth::user()->teacher?->id ?? null;

        if (! $teacherId) {
            return [];
        }

        $kelasAmpuCount = ClassSubjectTeacher::where('teacher_id', $teacherId)->count();

        $todayDayOfWeek = Carbon::now()->dayOfWeekIso; // 1 (Monday) to 7 (Sunday)

        $jadwalHariIniCount = Schedule::whereHas('classSubjectTeacher', function ($query) use ($teacherId) {
            $query->where('teacher_id', $teacherId);
        })->where('day_of_week', $todayDayOfWeek)->count();

        return [
            Stat::make('Kelas yang Diampu', $kelasAmpuCount)
                ->description('Total penugasan kelas')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('primary'),
            Stat::make('Jadwal Hari Ini', $jadwalHariIniCount)
                ->description('Total sesi mengajar hari ini')
                ->descriptionIcon('heroicon-m-clock')
                ->color('success'),
        ];
    }
}
