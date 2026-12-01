<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\TimeSlot;
use App\Models\BookingAssign;
use App\Models\Professional;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\BookingAssignedMail;
use Illuminate\Support\Facades\Mail;
use App\Models\ProfessionalAccount;
use App\Mail\BookingAssignedToProfessionalMail;




class BookingController extends Controller
{
    public function create(Service $service)
    {
        $availableSlots = TimeSlot::where('service_id', $service->id)
            ->where('status', 'available')
            ->get();

        return view('bookings.create', compact('service', 'availableSlots'));
    }

    public function store(Request $request, Service $service)
    {
        $request->validate([
            'date' => 'required|date',
            'time' => 'required|string',
        ]);

        // Check if the slot is available
        $timeSlot = TimeSlot::where('service_id', $service->id)
            ->where('date', $request->date)
            ->where('time', $request->time)
            ->where('status', 'available')
            ->first();

        if (!$timeSlot) {
            return back()->with('error', 'This time slot is no longer available.');
        }

        Booking::create([
            'user_id' => Auth::id(),
            'service_id' => $service->id,
            'date' => $request->date,
            'time' => $request->time,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);

        // Mark the slot as booked
        $timeSlot->update(['status' => 'booked']);

        return redirect()->route('user.bookings')->with('success', 'Booking successful! Please complete the payment.');
    }


            // Booking list for admin 

            public function showBookingtoAdmin(Request $request)
            {
                $query = Booking::with('service')->orderBy('created_at', 'desc');
            
                // ✅ Search by Name, Email, or Service Name
                if ($request->filled('search')) {
                    $search = $request->search;
                    $query->where(function ($q) use ($search) {
                        $q->where('first_name', 'LIKE', "%$search%")
                          ->orWhere('last_name', 'LIKE', "%$search%")
                          ->orWhere('email', 'LIKE', "%$search%")
                          ->orWhereHas('service', function ($q) use ($search) {
                              $q->where('name', 'LIKE', "%$search%");
                          });
                    });
                }
            
                $bookings = $query->paginate(10);
            
                // ✅ If AJAX request, return only the table
                if ($request->ajax()) {
                    return view('admin.booking.partials.table', compact('bookings'))->render();
                }
            
                return view('admin.booking.list', compact('bookings'));
            }
            
            

            
        // Delete booking
        public function destroy($id)
        {
            $booking = Booking::findOrFail($id);
            $booking->delete();

            return redirect()->route('admin.booking.list')->with('success', 'Booking deleted successfully.');
        }



        public function showBookingAssign($id)
        {
            $booking = Booking::findOrFail($id);
            
            // Static professionals ya database se fetch karlo
            $professionals = Professional::all(); 
        
            return view("admin.booking.assign", compact('booking', 'professionals'));
        }
           public function assignBooking(Request $request, $id)
{
    $request->validate([
        'professional_id' => 'required|exists:professional_accounts,id',
    ]);

    BookingAssign::create([
        'booking_id' => $id,
        'professional_id' => $request->professional_id,
    ]);

    Booking::where('id', $id)->update(['status' => 'assigned']);

    $booking = Booking::with('service')->find($id);
    $professional = ProfessionalAccount::find($request->professional_id);

    // Safe email to user
    try {
        if (filter_var($booking->email, FILTER_VALIDATE_EMAIL)) {
            Mail::to($booking->email)->send(new BookingAssignedMail($booking));
        }
    } catch (\Exception $e) {
        // Log or ignore
    }

    // Safe email to professional
    try {
        if (filter_var($professional->email, FILTER_VALIDATE_EMAIL)) {
            Mail::to($professional->email)->send(new BookingAssignedToProfessionalMail($booking, $professional));
        }
    } catch (\Exception $e) {
        // Log or ignore
    }

    return redirect()->route('admin.booking.list')->with('success', 'Booking successfully assigned to the professional.');
}

}

