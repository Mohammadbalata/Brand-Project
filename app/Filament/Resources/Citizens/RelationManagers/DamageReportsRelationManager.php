<?php

namespace App\Filament\Resources\Citizens\RelationManagers;

use App\Filament\Resources\DamageReports\DamageReportResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class DamageReportsRelationManager extends RelationManager
{
    protected static string $relationship = 'damageReports';

    protected static ?string $relatedResource = DamageReportResource::class;


    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $user = authPanelUser();

                if ($user->is_super_admin) {
                    return;
                }

                $query->whereIn('neighborhood_id', $user->neighborhoods()->pluck('id'));
            })
            ->columns([
                TextColumn::make('report_code')
                    ->label(__('app.report_code'))
                    ->url(fn($record) => DamageReportResource::getUrl('view', ['record' => $record]))
,
                TextColumn::make('status')
                    ->badge()
                    ->label(__('app.status')),


                TextColumn::make('neighborhood.name')
                    ->label(__('app.neighborhood'))
,
                TextColumn::make('created_at')
                    ->label(__('app.created_at'))
                    ->dateTime(),


            ])->filters([])->headerActions([])->toolbarActions([]);
    }
}
