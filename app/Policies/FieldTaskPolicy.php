<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\FieldTask;
use Illuminate\Auth\Access\HandlesAuthorization;

class FieldTaskPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:FieldTask');
    }

    public function view(AuthUser $authUser, FieldTask $fieldTask): bool
    {
        return $authUser->can('View:FieldTask');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:FieldTask');
    }

    public function update(AuthUser $authUser, FieldTask $fieldTask): bool
    {
        return $authUser->can('Update:FieldTask');
    }

    public function delete(AuthUser $authUser, FieldTask $fieldTask): bool
    {
        return $authUser->can('Delete:FieldTask');
    }

    public function restore(AuthUser $authUser, FieldTask $fieldTask): bool
    {
        return $authUser->can('Restore:FieldTask');
    }

    public function forceDelete(AuthUser $authUser, FieldTask $fieldTask): bool
    {
        return $authUser->can('ForceDelete:FieldTask');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:FieldTask');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:FieldTask');
    }

    public function replicate(AuthUser $authUser, FieldTask $fieldTask): bool
    {
        return $authUser->can('Replicate:FieldTask');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:FieldTask');
    }

}