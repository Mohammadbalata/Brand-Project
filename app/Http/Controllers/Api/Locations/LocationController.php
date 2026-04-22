<?php

namespace App\Http\Controllers\Api\Locations;

use App\Http\Controllers\Controller;
use App\Http\Resources\LandmarkCollection;
use App\Models\Governorate;
use App\Models\Landmark;
use App\Models\Municipality;
use App\Models\Neighborhood;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class LocationController extends Controller
{
    public function getGovernorates()
    {
        $governorates = Cache::get('governorates');
        if (!$governorates) {
            $governorates = Governorate::select('id', 'name', 'latitude', 'longitude')->get();
            Cache::put('governorates', $governorates, now()->addDay());
        }
        return jsonResponse(
            true,
            200,
            __('app.api.messages.governorates_retrieved_successfully'),
            ['governorates' => $governorates],
        );
    }

    public function getMunicipalitiesOfGovernorat(Request $request)
    {

        $request->validate([
            'governorate_id' => 'required|integer|exists:governorates,id'
        ]);

        $governorate = Governorate::find($request->governorate_id);

        if (!$governorate) {
            return errorResponse(__('app.api.messages.governorate_not_found'), 401);
        }

        $municipalities = Cache::get('municipalities_of_governorate_' . $request->governorate_id);
        if (!$municipalities) {
            $municipalities = $governorate->municipalities()->select('id', 'name', 'latitude', 'longitude')->get();
            Cache::put('municipalities_of_governorate_' . $request->governorate_id, $municipalities, now()->addDay());
        }
        return jsonResponse(
            true,
            200,
            __('app.api.messages.municipalities_retrieved_successfully'),
            ['municipalities' => $municipalities],
        );
    }

    public function getNeighborhoodsOfMunicipality(Request $request)
    {

        $request->validate([
            'municipality_id' => 'required|integer|exists:municipalities,id'
        ]);

        $municipality = Municipality::find($request->municipality_id);

        if (!$municipality) {
            return errorResponse(__('app.api.messages.municipality_not_found'), 401);
        }

        $neighborhoods = Cache::get('neighborhoods_of_municipality_' . $request->municipality_id);
        if (!$neighborhoods) {
            $neighborhoods = $municipality->neighborhoods()->select('id', 'name', 'latitude', 'longitude')->get();
            Cache::put('neighborhoods_of_municipality_' . $request->municipality_id, $neighborhoods, now()->addDay());
        }
        return jsonResponse(
            true,
            200,
            __('app.api.messages.neighborhoods_retrieved_successfully'),
            ['neighborhoods' => $neighborhoods],
        );
    }


    public function getLanmarksOfNeighborhood(Request $request)
    {
        $validated = $request->validate([
            'neighborhood_id' => 'required|exists:neighborhoods,id',
            'search' => 'nullable|string|max:255',
            'per_page' => 'nullable|integer|min:1|max:100',
            'page' => 'nullable|integer|min:1',
        ]);

        $perPage = $validated['per_page'] ?? 10;
        $page = $validated['page'] ?? 1;
        $neighborhoodId = $validated['neighborhood_id'];
        $search = $validated['search'] ?? null;

        $landmarkIds = Cache::remember(
            "landmarks:neighborhood:{$neighborhoodId}:ids",
            now()->addMinutes(30),
            fn() => Landmark::where('neighborhood_id', $neighborhoodId)->pluck('id')
        );

        $query = Landmark::query()
            ->whereIn('id', $landmarkIds)
            ->select('id', 'name', 'latitude', 'longitude')
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });

        $landmarks = $query->paginate($perPage, ['*'], 'page', $page);

        return jsonResponse(
            true,
            200,
            __('app.api.messages.landmarks_retrieved_successfully'),
            ['landmarks' => new LandmarkCollection($landmarks)]
        );
    }

    public function getNeighborhoods(Request $request)
    {
        $neighborhoods = Cache::get('neighborhoods');
        if (!$neighborhoods) {
            $neighborhoods = Neighborhood::all();
            Cache::put('neighborhoods', $neighborhoods, now()->addDay());
        }
        return jsonResponse(
            true,
            200,
            __('app.api.messages.neighborhoods_retrieved_successfully'),
            ['neighborhoods' => $neighborhoods],
        );
    }
}
