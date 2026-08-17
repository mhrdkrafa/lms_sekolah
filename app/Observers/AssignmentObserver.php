<?php

namespace App\Observers;

use App\Models\Assignment;
use App\Notifications\NewAssignmentNotification;

class AssignmentObserver
{
    /**
     * Handle the Assignment "created" event.
     */
    public function created(Assignment $assignment): void
    {
        $students = $assignment->classSubjectTeacher->classroom->students;
        foreach ($students as $student) {
            if ($student->user) {
                $student->user->notify(new NewAssignmentNotification($assignment));
            }
        }
    }

    /**
     * Handle the Assignment "updated" event.
     */
    public function updated(Assignment $assignment): void
    {
        //
    }

    /**
     * Handle the Assignment "deleted" event.
     */
    public function deleted(Assignment $assignment): void
    {
        //
    }

    /**
     * Handle the Assignment "restored" event.
     */
    public function restored(Assignment $assignment): void
    {
        //
    }

    /**
     * Handle the Assignment "force deleted" event.
     */
    public function forceDeleted(Assignment $assignment): void
    {
        //
    }
}
