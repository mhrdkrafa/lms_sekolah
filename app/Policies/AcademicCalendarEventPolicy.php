<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\AcademicCalendarEvent;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class AcademicCalendarEventPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:AcademicCalendarEvent');
    }

    public function view(AuthUser $authUser, AcademicCalendarEvent $academicCalendarEvent): bool
    {
        return $authUser->can('View:AcademicCalendarEvent');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:AcademicCalendarEvent');
    }

    public function update(AuthUser $authUser, AcademicCalendarEvent $academicCalendarEvent): bool
    {
        return $authUser->can('Update:AcademicCalendarEvent');
    }

    public function delete(AuthUser $authUser, AcademicCalendarEvent $academicCalendarEvent): bool
    {
        return $authUser->can('Delete:AcademicCalendarEvent');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:AcademicCalendarEvent');
    }

    public function restore(AuthUser $authUser, AcademicCalendarEvent $academicCalendarEvent): bool
    {
        return $authUser->can('Restore:AcademicCalendarEvent');
    }

    public function forceDelete(AuthUser $authUser, AcademicCalendarEvent $academicCalendarEvent): bool
    {
        return $authUser->can('ForceDelete:AcademicCalendarEvent');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:AcademicCalendarEvent');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:AcademicCalendarEvent');
    }

    public function replicate(AuthUser $authUser, AcademicCalendarEvent $academicCalendarEvent): bool
    {
        return $authUser->can('Replicate:AcademicCalendarEvent');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:AcademicCalendarEvent');
    }
}
