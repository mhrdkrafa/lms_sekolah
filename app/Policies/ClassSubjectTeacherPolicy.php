<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ClassSubjectTeacher;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class ClassSubjectTeacherPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ClassSubjectTeacher');
    }

    public function view(AuthUser $authUser, ClassSubjectTeacher $classSubjectTeacher): bool
    {
        return $authUser->can('View:ClassSubjectTeacher');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ClassSubjectTeacher');
    }

    public function update(AuthUser $authUser, ClassSubjectTeacher $classSubjectTeacher): bool
    {
        return $authUser->can('Update:ClassSubjectTeacher');
    }

    public function delete(AuthUser $authUser, ClassSubjectTeacher $classSubjectTeacher): bool
    {
        return $authUser->can('Delete:ClassSubjectTeacher');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ClassSubjectTeacher');
    }

    public function restore(AuthUser $authUser, ClassSubjectTeacher $classSubjectTeacher): bool
    {
        return $authUser->can('Restore:ClassSubjectTeacher');
    }

    public function forceDelete(AuthUser $authUser, ClassSubjectTeacher $classSubjectTeacher): bool
    {
        return $authUser->can('ForceDelete:ClassSubjectTeacher');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ClassSubjectTeacher');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ClassSubjectTeacher');
    }

    public function replicate(AuthUser $authUser, ClassSubjectTeacher $classSubjectTeacher): bool
    {
        return $authUser->can('Replicate:ClassSubjectTeacher');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ClassSubjectTeacher');
    }
}
