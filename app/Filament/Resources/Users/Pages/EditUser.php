<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Spatie\Permission\PermissionRegistrar;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    /**
     * Field names from the user form (non-permission keys). Anything in the
     * submitted action data that isn't in this list is a Shield matrix key.
     */
    public static function userFormKeys(): array
    {
        return ['name', 'email', 'password', 'is_active', 'neighborhoods', 'roles'];
    }

    /**
     * Flatten the Shield matrix state into the list of permission names that
     * should be stored as *direct* permissions on the user — i.e. everything
     * the admin ticked minus whatever the user's role already grants.
     */
    public static function extractDirectPermissions(array $data, ?User $record): Collection
    {
        $permissionData = Arr::except($data, self::userFormKeys());

        $names = collect($permissionData)
            ->values()
            ->flatten()
            ->filter(fn($value) => is_string($value) && $value !== '')
            ->unique()
            ->values();

        $inherited = $record
            ? $record->getPermissionsViaRoles()->pluck('name')
            : collect();

        return $names->diff($inherited)->values();
    }

    public static function syncDirectPermissions(User $user, Collection $permissionNames): void
    {
        $user->syncPermissions($permissionNames->all());

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
