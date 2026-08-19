<?php

namespace App\Filament\Parent\Widgets;

use Filament\Widgets\Widget;

class ChildrenOverviewWidget extends Widget
{
    protected string $view = 'filament.parent.widgets.children-overview-widget';
    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $user = auth()->user();
        $guardian = $user->guardian;
        
        return [
            'children' => $guardian ? $guardian->students()->with(['user', 'classroomStudents.classroom', 'bills'])->get() : collect(),
        ];
    }
}
