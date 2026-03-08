<?php

namespace App\Http\Controllers\Api\Neighborhoods;

use App\Http\Controllers\Controller;
use App\Models\Neighborhood;
use Illuminate\Support\Facades\Cache;

class NeighborhoodController extends Controller
{
    public function index()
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
