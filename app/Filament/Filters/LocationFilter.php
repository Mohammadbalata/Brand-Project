<?php

namespace App\Filament\Filters;

use App\Models\Governorate;
use App\Models\Landmark;
use App\Models\Municipality;
use App\Models\Neighborhood;
use Filament\Forms\Components\Select;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class LocationFilter
{
    /**
     * Returns a Filament v4-compatible cascading location filter.
     *
     * Usage inside ->filters([]):
     *   LocationFilter::make(),
     */
    public static function make(): Filter
    {
        return Filter::make('location')
            ->label(__('app.location'))
            ->schema([
                Select::make('governorate_id')
                    ->label(__('app.governorate'))
                    ->options(fn() => Governorate::orderBy('name')->pluck('name', 'id'))
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function (callable $set) {
                        $set('municipality_id', null);
                        $set('neighborhood_id', null);
                        $set('landmark_id', null);
                    }),

                Select::make('municipality_id')
                    ->label(__('app.municipality'))
                    ->options(function (callable $get) {
                        $governorateId = $get('governorate_id');

                        return Municipality::query()
                            ->when($governorateId, fn(Builder $q) => $q->where('governorate_id', $governorateId))
                            ->orderBy('name')
                            ->pluck('name', 'id');
                    })
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function (callable $set) {
                        $set('neighborhood_id', null);
                        $set('landmark_id', null);
                    }),

                Select::make('neighborhood_id')
                    ->label(__('app.neighborhood'))
                    ->options(function (callable $get) {
                        $municipalityId = $get('municipality_id');

                        return Neighborhood::query()
                            ->when($municipalityId, fn(Builder $q) => $q->where('municipality_id', $municipalityId))
                            ->orderBy('name')
                            ->pluck('name', 'id');
                    })
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function (callable $set) {
                        $set('landmark_id', null);
                    }),

                Select::make('landmark_id')
                    ->label(__('app.landmark'))
                    ->options(function (callable $get) {
                        $neighborhoodId = $get('neighborhood_id');

                        return Landmark::query()
                            ->when($neighborhoodId, fn(Builder $q) => $q->where('neighborhood_id', $neighborhoodId))
                            ->orderBy('name')
                            ->pluck('name', 'id');
                    })
                    ->searchable()
                    ->preload(),
            ])
            ->query(function (Builder $query, array $data): Builder {
                return $query
                    ->when(
                        data_get($data, 'governorate_id'),
                        fn(Builder $q, $v) => $q->where('governorate_id', $v)
                    )
                    ->when(
                        data_get($data, 'municipality_id'),
                        fn(Builder $q, $v) => $q->where('municipality_id', $v)
                    )
                    ->when(
                        data_get($data, 'neighborhood_id'),
                        fn(Builder $q, $v) => $q->where('neighborhood_id', $v)
                    )
                    ->when(
                        data_get($data, 'landmark_id'),
                        fn(Builder $q, $v) => $q->where('landmark_id', $v)
                    );
            })
            ->indicateUsing(function (array $data): array {
                $indicators = [];

                if ($id = data_get($data, 'governorate_id')) {
                    $indicators['governorate_id'] = __('app.governorate') . ': ' .
                        (Governorate::find($id)?->name ?? $id);
                }

                if ($id = data_get($data, 'municipality_id')) {
                    $indicators['municipality_id'] = __('app.municipality') . ': ' .
                        (Municipality::find($id)?->name ?? $id);
                }

                if ($id = data_get($data, 'neighborhood_id')) {
                    $indicators['neighborhood_id'] = __('app.neighborhood') . ': ' .
                        (Neighborhood::find($id)?->name ?? $id);
                }

                if ($id = data_get($data, 'landmark_id')) {
                    $indicators['landmark_id'] = __('app.landmark') . ': ' .
                        (Landmark::find($id)?->name ?? $id);
                }

                return $indicators;
            });
    }
}
