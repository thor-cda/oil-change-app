<?php

namespace App\Http\Controllers;

use App\Models\OilCheck;
use Illuminate\Http\Request;
use Carbon\Carbon;

class OilCheckController extends Controller
{
    public function index()
    {
        return view('check_form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'current_odometer' => 'required|integer|gte:previous_odometer',
            'previous_change_date' => 'required|date|before:today',
            'previous_odometer' => 'required|integer|min:0',
        ]);

        $check = OilCheck::create($validated);

        return redirect()->route('check.result', $check->id);
    }

    public function show($id)
    {
        $check = OilCheck::findOrFail($id);
        $kmDiff = $check->current_odometer - $check->previous_odometer;
        $monthsDiff = Carbon::parse($check->previous_change_date)->diffInMonths(now());
        $isDue = ($kmDiff >= 5000 || $monthsDiff >= 6);

        return view('result', compact('check', 'isDue'));
    }
}