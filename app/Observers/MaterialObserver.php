<?php

namespace App\Observers;

use App\Models\Material;
use App\Notifications\NewMaterialNotification;

class MaterialObserver
{
    /**
     * Handle the Material "created" event.
     */
    public function created(Material $material): void
    {
        if ($material->status === 'published') {
            $this->notifyStudents($material);
        }
    }

    /**
     * Handle the Material "updated" event.
     */
    public function updated(Material $material): void
    {
        if ($material->wasChanged('status') && $material->status === 'published') {
            $this->notifyStudents($material);
        }
    }

    private function notifyStudents(Material $material)
    {
        $students = $material->classSubjectTeacher->classroom->students;
        foreach ($students as $student) {
            if ($student->user) {
                \Filament\Notifications\Notification::make()
                    ->title('Materi Baru: ' . $material->title)
                    ->body('Materi baru telah dipublikasi di kelas Anda.')
                    ->icon('heroicon-o-book-open')
                    ->success()
                    ->sendToDatabase($student->user);
            }
        }
    }

    /**
     * Handle the Material "deleted" event.
     */
    public function deleted(Material $material): void
    {
        //
    }

    /**
     * Handle the Material "restored" event.
     */
    public function restored(Material $material): void
    {
        //
    }

    /**
     * Handle the Material "force deleted" event.
     */
    public function forceDeleted(Material $material): void
    {
        //
    }
}
