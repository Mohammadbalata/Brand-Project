<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\Neighborhood;
use App\Models\User;
use BezhanSalleh\FilamentShield\Resources\Roles\RoleResource;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)
            ->components([
                TextInput::make('name')
                    ->label(__('app.name'))
                    ->required(),

                TextInput::make('email')
                    ->email()
                    ->label(__('app.email'))
                    ->required()
                    ->unique(ignoreRecord: true),

                TextInput::make('password')
                    ->password()
                    ->label(__('app.password'))
                    ->required(fn($context) => $context === 'create')
                    ->dehydrateStateUsing(fn($state) => $state ? bcrypt($state) : null)
                    ->dehydrated(fn($state) => filled($state))
                    ->hint(fn($context) => $context === 'edit' ? __('app.password_edit_hint') : null),

                Toggle::make('is_active')
                    ->label(__('app.is_active'))
                    ->disabled(
                        fn($record) => Auth::id() === $record?->id ||
                            ! Auth::user()?->can('Update:User') ||
                            $record?->is_super_admin
                    )
                    ->default(true),

                Select::make('neighborhoods')
                    ->label(__('app.neighborhoods'))
                    ->multiple()
                    ->relationship('neighborhoods', 'name')
                    ->searchable()
                    ->preload(false)
                    ->suffixAction(
                        Action::make('toggle_select_all')
                            ->icon('heroicon-o-check')
                            ->label(
                                fn(Get $get) =>
                                count($get('neighborhoods') ?? []) === Neighborhood::count()
                                    ? 'Deselect All'
                                    : 'Select All'
                            )
                            ->action(function (Get $get, Set $set) {
                                $allIds = Neighborhood::pluck('id')->toArray();
                                $current = $get('neighborhoods') ?? [];

                                if (count($current) === count($allIds)) {
                                    $set('neighborhoods', []);
                                    return;
                                }

                                $set('neighborhoods', $allIds);
                            })
                    ),

                Select::make('roles')
                    ->label(__('app.roles'))
                    ->multiple()
                    ->relationship('roles', 'name')
                    ->saveRelationshipsUsing(fn($record, $state) => $record->syncRoles($state))
                    ->preload()
                    ->searchable(),
            ]);
    }

    /**
     * Build the permissions matrix for the row-action modal. Each CheckboxList
     * is hydrated from the user's current permissions (direct + inherited) and
     * inherited ones are disabled so the admin can't toggle them off here.
     */
    public static function permissionsMatrix(): Component
    {
        $tabs = RoleResource::getShieldFormComponents();

        self::applyRowActionOverlay($tabs);

        return $tabs;
    }

    private static function applyRowActionOverlay(Component $root): void
    {
        $walk = function ($node) use (&$walk): void {
            if ($node instanceof CheckboxList) {
                $node->afterStateHydrated(function (CheckboxList $component, ?User $record): void {
                    if (! $record) {
                        return;
                    }

                    $optionNames = array_keys($component->getOptions());

                    $owned = array_values(array_unique(array_merge(
                        $record->permissions->pluck('name')->all(),
                        $record->getPermissionsViaRoles()->pluck('name')->all(),
                    )));

                    $component->state(array_values(array_intersect($optionNames, $owned)));
                });

                $node->disableOptionWhen(function (string $value, ?User $record): bool {
                    if (! $record) {
                        return false;
                    }

                    static $cache = [];
                    $key = $record->getKey();
                    $cache[$key] ??= $record->getPermissionsViaRoles()->pluck('name')->all();

                    return in_array($value, $cache[$key], true);
                });

                // Include disabled (inherited) options in the `in:` rule —
                // by default Filament only allows enabled options, which
                // rejects the pre-checked inherited values.
                $node->in(fn(CheckboxList $component) => array_keys($component->getOptions()));

                return;
            }

            if (! is_object($node)) {
                return;
            }

            try {
                $property = new \ReflectionProperty($node, 'childComponents');
            } catch (\ReflectionException) {
                return;
            }

            $property->setAccessible(true);
            $buckets = $property->getValue($node) ?? [];

            foreach ($buckets as $components) {
                foreach ((array) $components as $child) {
                    $walk($child);
                }
            }
        };

        $walk($root);
    }
}
