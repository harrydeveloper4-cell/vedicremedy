<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\BookingAssign;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Booking;
use App\Models\Recording;

class SessionInqueriesProfessional extends Controller
{

    // Show Booking to Professional 


    public function showBooking(Request $request)
    {
        $professionalId = Auth::id();

        // Unread count for sidebar
        $unreadBookings = BookingAssign::where('professional_id', $professionalId)
            ->where('is_read', false)
            ->count();

        // Search functionality
        $query = BookingAssign::where('professional_id', $professionalId)
            ->with(['booking.service', 'booking.user'])->orderBy('created_at', 'desc');

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->whereHas('booking.user', function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            });
        }

        // Fetch bookings with pagination (10 per page)
        $bookings = $query->paginate(10);

        // Mark all as read
        BookingAssign::where('professional_id', $professionalId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('professional.booking.list', compact('bookings', 'unreadBookings'));
    }



    public function acceptBooking($id)
    {
        $bookingAssign = BookingAssign::find($id);

        if ($bookingAssign) {
            $bookingAssign->status = 'accepted';

            // Unique meeting link generate karo
            $roomName = 'Meeting-' . Str::uuid(); // Unique Room Name
            $meetingLink = "https://meet.jit.si/{$roomName}";

            // Save meeting link in database
            $bookingAssign->meeting_link = $meetingLink;
            $bookingAssign->save();

            // Booking table ka status bhi update karo
            Booking::where('id', $bookingAssign->booking_id)->update(['status' => 'approved']);

            return redirect()->route('professional.booking.list')->with('success', 'Booking Accepted Successfully!');
        }

        return redirect()->route('professional.booking.list')->with('error', 'Booking Not Found!');
    }


    public function rejectBooking($id)
    {
        $bookingAssign = BookingAssign::find($id);
        if ($bookingAssign) {
            $bookingAssign->status = 'rejected';
            $bookingAssign->save();

            // Actual booking ki status "pending" karna taake admin reassign kar sakay
            Booking::where('id', $bookingAssign->booking_id)->update(['status' => 'pending']);

            return redirect()->route('professional.booking.list')->with('success', 'Booking Rejected Successfully!');
        }
        return redirect()->route('professional.booking.list')->with('error', 'Booking Not Found!');
    }

    public function recordList()
    {
        $professional = Auth::user();

        // Authenticated professional ki recordings get karo
        $recordings = Recording::where('professional_email', $professional->email)
            ->latest()
            ->get();

        return view('professional.recordings.list', compact('recordings'));
    }






}
