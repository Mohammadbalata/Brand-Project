<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class LandmarkCollection extends BaseCollection
{
    public $collects = LandmarkResource::class;
}
