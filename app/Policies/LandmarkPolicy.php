<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Landmark;
use Illuminate\Auth\Access\HandlesAuthorization;

class LandmarkPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Landmark');
    }

    public function view(AuthUser $authUser, Landmark $landmark): bool
    {
        return $authUser->can('View:Landmark');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Landmark');
    }

    public function update(AuthUser $authUser, Landmark $landmark): bool
    {
        return $authUser->can('Update:Landmark');
    }

    public function delete(AuthUser $authUser, Landmark $landmark): bool
    {
        return $authUser->can('Delete:Landmark');
    }

    public function restore(AuthUser $authUser, Landmark $landmark): bool
    {
        return $authUser->can('Restore:Landmark');
    }

    public function forceDelete(AuthUser $authUser, Landmark $landmark): bool
    {
        return $authUser->can('ForceDelete:Landmark');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Landmark');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Landmark');
    }

    public function replicate(AuthUser $authUser, Landmark $landmark): bool
    {
        return $authUser->can('Replicate:Landmark');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Landmark');
    }

}