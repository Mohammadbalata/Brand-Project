<?php

namespace App\Http\Controllers\Api\Neighborhoods;

use App\Http\Controllers\Controller;
use App\Models\Neighborhood;

class NeighborhoodController extends Controller
{
    public function index()
    {
        $neighborhoods = Neighborhood::all();
        return jsonResponse(
            true,
            200,
            __('app.api.messages.neighborhoods_retrieved_successfully'),
            ['neighborhoods' => $neighborhoods],
        );
    }
}
