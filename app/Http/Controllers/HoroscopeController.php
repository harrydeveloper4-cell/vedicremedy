<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HoroscopeBooking;
use Illuminate\Support\Facades\Auth;

class HoroscopeController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'zodiac_sign' => 'required|string|max:255',
        'service_id' => 'required|integer',
    ]);

    $booking = HoroscopeBooking::create([
        'user_id' => Auth::id(),
        'service_id' => $request->service_id,
        'zodiac_sign' => $request->zodiac_sign,
        'time_slot' => now(), // Later, user will select a slot
    ]);

    return redirect()->route('pages.service', ['slug' => 'horoscope-remedy'])->with('success', 'Booking Successful!');
}


    public function redirectToService($id)
{
    $service = Service::findOrFail($id);

    if ($service->id == 8) {
        return redirect()->route('select-star');
    } else {
        return redirect()->route('pages.service', ['slug' => $service->slug]);
    }
}

    
    
}

