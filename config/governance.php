<?php

return [
    /*
    |--------------------------------------------------------------------------
    | QC Sampling Rate
    |--------------------------------------------------------------------------
    |
    | Percentage chance (1-100) that a report will be selected for Quality
    | Control field verification. Default: 7% (within the 5-10% range).
    |
    */
    'qc_sampling_rate' => env('GOVERNANCE_QC_SAMPLING_RATE', 7),

    /*
    |--------------------------------------------------------------------------
    | GIS Confidence Threshold
    |--------------------------------------------------------------------------
    |
    | Minimum confidence score for GIS flags. Reports with GIS confidence
    | below this threshold will be auto-suggested for field verification.
    |
    */
    'gis_confidence_threshold' => env('GOVERNANCE_GIS_CONFIDENCE_THRESHOLD', 60),

    /*
    |--------------------------------------------------------------------------
    | Spatial Proximity Threshold
    |--------------------------------------------------------------------------
    |
    | Distance in decimal degrees for detecting spatial duplicates.
    | ~0.0005 degrees ≈ 50 meters at Gaza's latitude.
    |
    */
    'spatial_proximity_threshold' => env('GOVERNANCE_SPATIAL_PROXIMITY_THRESHOLD', 0.0005),

    /*
    |--------------------------------------------------------------------------
    | Default SLA Hours
    |--------------------------------------------------------------------------
    |
    | Default SLA deadline (in hours) for field tasks if not specified.
    |
    */
    'default_sla_hours' => env('GOVERNANCE_DEFAULT_SLA_HOURS', 24),
];
