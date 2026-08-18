<?php

namespace App\Filament\Parent\Widgets;

use Filament\Widgets\Widget;

class ChildrenOverviewWidget extends Widget
{
    protected string $view = 'filament.parent.widgets.children-overview-widget';
    protected int | string | array $columnSpan = 'full';

    public $children = [];

    public function mount()
    {
        $user = auth()->user();
        $guardian = $user->guardian;
        
        if ($guardian) {
            $this->children = $guardian->students()->with(['user', 'classroomStudents.classroom', 'bills'])->get();
        }
    }
}
