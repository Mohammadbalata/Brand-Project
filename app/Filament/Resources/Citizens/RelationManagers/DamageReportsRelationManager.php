<?php

namespace App\Filament\Resources\Citizens\RelationManagers;

use App\Filament\Resources\DamageReports\DamageReportResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class DamageReportsRelationManager extends RelationManager
{
    protected static string $relationship = 'damageReports';

    protected static ?string $relatedResource = DamageReportResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $user = Auth::user();

                if ($user->is_super_admin) {
                    return;
                }

                $query->where('neighborhood_id', $user->neighborhood_id);
            })
            ->headerActions([
                CreateAction::make(),
            ]);
    }
}
