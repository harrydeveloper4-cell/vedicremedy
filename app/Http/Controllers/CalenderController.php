<?php

namespace App\Http\Controllers;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Models\Booking;
class CalenderController extends Controller
{
   
    
    private function getStatusColor($status)
    {
        return match ($status) {
            'approved' => '#28a745',  // Green
            'assigned' => '#ffc107',  // Yellow
            'pending' => '#007bff',   // Blue
            default => '#dc3545'      // Red (for cancelled or unknown status)
        };
    }

    public function showService($service)
    {
        // Service ID find karo dynamically
        $serviceId = Service::where('name', ucfirst(str_replace('-', ' ', $service)) . ' Remedy')->value('id');
    
        if (!$serviceId) {
            return back()->with('error', ucfirst($service) . ' service not found.');
        }
    
        // Specific service ki bookings fetch karo
        $bookings = Booking::where('service_id', $serviceId)
                            ->whereIn('status', ['approved', 'assigned', 'pending'])
                            ->get();
    
        $events = $bookings->map(function ($booking) use ($service) {
            return [
                'title'  => ucfirst($service) . ': ' . ucfirst($booking->status),
                'start'  => \Carbon\Carbon::parse($booking->time_slot)->toISOString(),
                'color'  => $this->getStatusColor($booking->status),
            ];
        });
    
        return view('admin.calender.show', compact('events', 'service'));
    }
    
    

    
}
