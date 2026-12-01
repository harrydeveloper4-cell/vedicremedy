<?php

namespace App\Http\Controllers;

use App\Models\TimeSlot;
use App\Models\Service;
use Illuminate\Http\Request;

class TimeSlotController extends Controller
{
    public function index(Service $service)
    {
        $slots = TimeSlot::where('service_id', $service->id)->get();
        return view('timeslots.index', compact('slots', 'service'));
    }

    public function create(Service $service)
    {
        return view('timeslots.create', compact('service'));
    }

    public function store(Request $request, Service $service)
    {
        $request->validate([
            'date' => 'required|date',
            'time' => 'required|string',
        ]);

        TimeSlot::create([
            'service_id' => $service->id,
            'date' => $request->date,
            'time' => $request->time,
            'status' => 'available',
        ]);

        return redirect()->route('timeslots.index', $service->id)->with('success', 'Time slot added successfully!');
    }
}
