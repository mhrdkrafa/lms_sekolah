<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\AcademicCalendarEvent;

class AcademicCalendarWidget extends Widget
{
    protected string $view = 'filament.widgets.academic-calendar-widget';
    protected int | string | array $columnSpan = 'full';

    public $events = [];

    public function mount()
    {
        $this->events = AcademicCalendarEvent::whereDate('end_date', '>=', now())
            ->orderBy('start_date', 'asc')
            ->take(5)
            ->get();
    }
}
