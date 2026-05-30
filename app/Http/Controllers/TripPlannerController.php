<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TripPlanner;
use Illuminate\Support\Facades\Auth;

class TripPlannerController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | SAVE TRIP
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
{
    try {

        $validated = $request->validate([

            'trip_name' => 'required|string|max:255',

            'start_date' => 'required|date',

            'end_date' => 'required|date',

            'planner_data' => 'required',

            'total_budget' => 'required|numeric'

        ]);

        $trip = TripPlanner::create([

            'user_id' => Auth::id(),

            'trip_name' => $validated['trip_name'],

            'start_date' => $validated['start_date'],

            'end_date' => $validated['end_date'],

            'planner_data' => json_encode(
                $request->planner_data
            ),

            'total_budget' => $validated['total_budget']

        ]);

        return response()->json([

            'success' => true,

            'message' => 'Planner saved successfully',

            'trip_id' => $trip->id

        ]);

    } catch (\Exception $e) {

        return response()->json([

            'success' => false,

            'message' => $e->getMessage()

        ], 500);
    }
}

    /*
    |--------------------------------------------------------------------------
    | VIEW TRIP
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $trip = TripPlanner::findOrFail($id);

        $plannerData = json_decode(
            $trip->planner_data,
            true
        );

        if(!$plannerData){
            $plannerData = [];
        }

        return view('trip-view', [

            'trip' => $trip,

            'plannerData' => $plannerData

        ]);
    }
}