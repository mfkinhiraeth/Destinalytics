<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripPlanner extends Model
{
    protected $fillable = [

        'user_id',
        'trip_name',
        'start_date',
        'end_date',
        'planner_data',
        'total_budget'

    ];

    protected $casts = [
    'planner_data' => 'array',
];
}