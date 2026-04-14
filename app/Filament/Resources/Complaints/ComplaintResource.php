<?php

namespace App\Filament\Resources\Complaints;

use App\Enums\AdminRoles;
use App\Enums\ComplaintStatus;
use App\Filament\Resources\Complaints\Pages\ListComplaints;
use App\Filament\Resources\Complaints\Pages\ViewComplaint;
use App\Filament\Resources\Complaints\Tables\ComplaintsTable;
use App\Models\Complaint;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ComplaintResource extends Resource
{
    protected static ?string $model = Complaint::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $recordTitleAttribute = 'code';

    protected static ?int $navigationSort = 6;

    public static function getModelLabel(): string
    {
        return __('app.complaint');
    }

    public static function getPluralModelLabel(): string
    {
        return __('app.complaints');
    }

    public static function getNavigationLabel(): string
    {
        return __('app.complaints');
    }

    public static function getNavigationBadge(): ?string
    {
        $count = static::getEloquentQuery()
            ->whereIn('status', [ComplaintStatus::PENDING, ComplaintStatus::ESCALATED])
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'danger';
    }

    public static function getEloquentQuery(): Builder
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$user) {
            return parent::getEloquentQuery()->whereRaw('1 = 0');
        }

        // Super admins and general supervisors see all complaints
        if ($user->is_super_admin || $user->hasRole(AdminRoles::GENERAL_SUPERVISOR->value)) {
            return parent::getEloquentQuery();
        }

        // District supervisors see complaints in their neighborhood
        if ($user->hasRole(AdminRoles::DISTRICT_SUPERVISOR->value)) {
            return parent::getEloquentQuery()
                ->where('neighborhood_id', $user->neighborhood_id);
        }

        // Others see nothing
        return parent::getEloquentQuery()->whereRaw('1 = 0');
    }

    public static function table(Table $table): Table
    {
        return ComplaintsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListComplaints::route('/'),
            'view' => ViewComplaint::route('/{record}'),
        ];
    }
}
