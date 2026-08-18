<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\Announcement;

class LatestAnnouncementsWidget extends Widget
{
    protected string $view = 'filament.widgets.latest-announcements-widget';
    protected int | string | array $columnSpan = 'full';

    public $announcements = [];

    public function mount()
    {
        $user = auth()->user();
        
        $query = Announcement::where('is_published', true)
            ->where(function ($q) use ($user) {
                $q->where('target_type', 'all');
                
                // Jika user punya role tertentu
                if ($user) {
                    $roleIds = $user->roles->pluck('id')->toArray();
                    $q->orWhere(function ($qRole) use ($roleIds) {
                        $qRole->where('target_type', 'role')
                              ->whereIn('target_id', $roleIds);
                    });
                    
                    // Logika spesifik role
                    if ($user->hasRole('student')) {
                        $classroomIds = $user->student?->classrooms()->pluck('classrooms.id')->toArray() ?? [];
                        $gradeLevelIds = $user->student?->classrooms()->pluck('classrooms.grade_level_id')->toArray() ?? [];
                        
                        $q->orWhere(function ($qStudent) use ($classroomIds, $gradeLevelIds) {
                            $qStudent->where('target_type', 'classroom')
                                     ->whereIn('target_id', $classroomIds)
                                     ->orWhere('target_type', 'grade_level')
                                     ->whereIn('target_id', $gradeLevelIds);
                        });
                    }
                    
                    if ($user->hasRole('parent')) {
                        // Parent inherits student announcements
                        $students = $user->guardian?->students ?? collect();
                        $classroomIds = [];
                        $gradeLevelIds = [];
                        
                        foreach($students as $student) {
                            $classroomIds = array_merge($classroomIds, $student->classrooms()->pluck('classrooms.id')->toArray());
                            $gradeLevelIds = array_merge($gradeLevelIds, $student->classrooms()->pluck('classrooms.grade_level_id')->toArray());
                        }
                        
                        $q->orWhere(function ($qParent) use ($classroomIds, $gradeLevelIds) {
                            $qParent->where('target_type', 'classroom')
                                     ->whereIn('target_id', $classroomIds)
                                     ->orWhere('target_type', 'grade_level')
                                     ->whereIn('target_id', $gradeLevelIds);
                        });
                    }
                }
            })
            ->latest('created_at')
            ->take(5);
            
        $this->announcements = $query->get();
    }
}
