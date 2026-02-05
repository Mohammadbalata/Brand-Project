<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\FieldTeam;
use Illuminate\Auth\Access\HandlesAuthorization;

class FieldTeamPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:FieldTeam');
    }

    public function view(AuthUser $authUser, FieldTeam $fieldTeam): bool
    {
        return $authUser->can('View:FieldTeam');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:FieldTeam');
    }

    public function update(AuthUser $authUser, FieldTeam $fieldTeam): bool
    {
        return $authUser->can('Update:FieldTeam');
    }

    public function delete(AuthUser $authUser, FieldTeam $fieldTeam): bool
    {
        return $authUser->can('Delete:FieldTeam');
    }

    public function restore(AuthUser $authUser, FieldTeam $fieldTeam): bool
    {
        return $authUser->can('Restore:FieldTeam');
    }

    public function forceDelete(AuthUser $authUser, FieldTeam $fieldTeam): bool
    {
        return $authUser->can('ForceDelete:FieldTeam');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:FieldTeam');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:FieldTeam');
    }

    public function replicate(AuthUser $authUser, FieldTeam $fieldTeam): bool
    {
        return $authUser->can('Replicate:FieldTeam');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:FieldTeam');
    }

}