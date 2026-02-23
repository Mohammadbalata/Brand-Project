<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\FieldTaskReport;
use Illuminate\Auth\Access\HandlesAuthorization;

class FieldTaskReportPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:FieldTaskReport');
    }

    public function view(AuthUser $authUser, FieldTaskReport $fieldTaskReport): bool
    {
        return $authUser->can('View:FieldTaskReport');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:FieldTaskReport');
    }

    public function update(AuthUser $authUser, FieldTaskReport $fieldTaskReport): bool
    {
        return $authUser->can('Update:FieldTaskReport');
    }

    public function delete(AuthUser $authUser, FieldTaskReport $fieldTaskReport): bool
    {
        return $authUser->can('Delete:FieldTaskReport');
    }

    public function restore(AuthUser $authUser, FieldTaskReport $fieldTaskReport): bool
    {
        return $authUser->can('Restore:FieldTaskReport');
    }

    public function forceDelete(AuthUser $authUser, FieldTaskReport $fieldTaskReport): bool
    {
        return $authUser->can('ForceDelete:FieldTaskReport');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:FieldTaskReport');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:FieldTaskReport');
    }

    public function replicate(AuthUser $authUser, FieldTaskReport $fieldTaskReport): bool
    {
        return $authUser->can('Replicate:FieldTaskReport');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:FieldTaskReport');
    }

}