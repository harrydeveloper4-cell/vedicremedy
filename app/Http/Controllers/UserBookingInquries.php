<?php

namespace App\Http\Controllers;
use App\Models\Recording;
use App\Models\BookingAssign;
use App\Models\Booking;
use App\Models\RefundRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stevebauman\Location\Facades\Location;
use Illuminate\Support\Facades\Storage;
use App\Mail\ThankYouEmail;
use Illuminate\Support\Facades\Mail;


class UserBookingInquries extends Controller
{
    public function showUserBooking(Request $request)
    {
        $userId = Auth::id();

        // Unread count for the sidebar
        $unreadBookings = BookingAssign::whereHas('booking', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->where('is_read', false)
            ->count();

        // Fetch bookings
        $bookings = BookingAssign::whereHas('booking', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->with(['professional', 'booking.service'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Mark all as read
        BookingAssign::whereHas('booking', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $ip = $request->ip();
        $location = Location::get($ip);
        $timezone = $location->timezone ?? 'UTC';

        return view('user.booking.list', compact('bookings', 'unreadBookings', 'timezone'));
    }

    public function showOrders(Request $request)
    {
        $userId = Auth::id(); // Logged-in user ka ID lo

        $query = Booking::with('refundRequest')->where('user_id', $userId)->orderBy('created_at', 'desc'); // Latest Orders First

        // Search Functionality
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%$search%")
                    ->orWhere('email', 'LIKE', "%$search%")
                    ->orWhere('status', 'LIKE', "%$search%")
                    ->orWhere('payment_status', 'LIKE', "%$search%")
                    ->orWhereHas('service', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%$search%");
                    });
            });
        }

        $orders = $query->paginate(10); // Pagination
        Booking::where('user_id', $userId)->where('is_read', false)->update(['is_read' => true]);

        return view('user.booking.order', compact('orders')); // Compact ke through data pass karo
    }


    public function meet($id)
    {
        $assign = BookingAssign::with('booking')->findOrFail($id);
        $meetingLink = $assign->meeting_link ?? 'https://meet.jit.si/defaultRoom';

        return view('user.booking.meet', compact('meetingLink'));
    }
    public function meetProfessional($id)
    {
        $assign = BookingAssign::with('booking')->findOrFail($id);
        $meetingLink = $assign->meeting_link ?? 'https://meet.jit.si/defaultRoom';

        return view('professional.booking.meet', compact('meetingLink'));
    }

    public function uploadRecording(Request $request)
    {
        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $path = $file->store('recordings', 'public');

            $professional = auth('professional')->user();

            // Get assigned booking for this professional (latest one)
            $bookingAssign = BookingAssign::where('professional_id', $professional->id)
                ->latest()
                ->first();

            $userName = 'N/A';
            $userEmail = 'N/A';
            $booking = null;

            if ($bookingAssign && $bookingAssign->booking && $bookingAssign->booking->user) {
                $user = $bookingAssign->booking->user;
                $userName = $user->name;
                $userEmail = $user->email;
                $booking = $bookingAssign->booking;
            }

            Recording::create([
                'user_name' => $userName,
                'user_email' => $userEmail,
                'professional_name' => $professional ? ($professional->first_name . ' ' . $professional->last_name) : 'N/A',
                'professional_email' => $professional->email ?? 'N/A',
                'video_path' => $path,
            ]);

            // Send thank you email to the client after call ends
            if ($booking && $booking->email) {
                try {
                    // Load the service relationship if not already loaded
                    if (!$booking->relationLoaded('service')) {
                        $booking->load('service');
                    }
                    Mail::to($booking->email)->send(new ThankYouEmail($booking));
                } catch (\Exception $e) {
                    // Log error but don't fail the upload
                    \Log::error('Failed to send thank you email: ' . $e->getMessage());
                }
            }

            return response()->json(['message' => 'Uploaded successfully']);
        }

        return response()->json(['message' => 'No file found'], 400);
    }


    public function record()
    {
        $user = Auth::user();

        // Authenticated user ki recordings get karo
        $recordings = Recording::where('user_email', $user->email)->latest()->get();

        return view('user.recordings.list', compact('recordings'));
    }

    // Show Recordings to admin 

    public function recordShowAdmin()
    {
        // Admin ko sabhi recordings dikhani hain (10 per page)
        $recordings = Recording::latest()->paginate(10);

        return view('admin.recordings.list', compact('recordings'));
    }

    /**
     * Get cancel/reschedule info
     */
    public function getCancelInfo($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Check if booking is already cancelled
        if ($booking->status === 'cancelled') {
            return response()->json(['error' => 'Booking is already cancelled'], 400);
        }

        // Check if booking is approved and paid
        if ($booking->status !== 'approved' || $booking->payment_status !== 'paid') {
            return response()->json(['error' => 'Only approved and paid bookings can be cancelled'], 400);
        }

        // Parse the booking date/time
        $bookingDateTime = \Carbon\Carbon::parse($booking->time_slot);
        $now = \Carbon\Carbon::now();
        $hoursUntilBooking = $now->diffInHours($bookingDateTime, false);

        // Check if within 48-hour window
        $isWithin48Hours = $hoursUntilBooking < 48 && $hoursUntilBooking > 0;

        // Check if already rescheduled
        $canReschedule = $booking->rescheduled_count < 1;

        // Return info for reschedule modal
        return response()->json([
            'success' => true,
            'booking' => $booking,
            'isWithin48Hours' => $isWithin48Hours,
            'canReschedule' => $canReschedule,
            'bookingDateTime' => $bookingDateTime->format('Y-m-d H:i:s'),
            'maxRescheduleDate' => $bookingDateTime->copy()->addDays(7)->format('Y-m-d')
        ]);
    }

    /**
     * Cancel booking
     */
    public function cancelBooking(Request $request, $id)
    {
        try {
            $booking = Booking::where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            // Check if booking is already cancelled
            if ($booking->status === 'cancelled') {
                return response()->json(['error' => 'Booking is already cancelled'], 400);
            }

            // Check if booking is approved and paid
            if ($booking->status !== 'approved' || $booking->payment_status !== 'paid') {
                return response()->json(['error' => 'Only approved and paid bookings can be cancelled'], 400);
            }

            // Cancel the booking
            $booking->status = 'cancelled';
            $booking->save();

            // Also mark any assignments as rejected (since cancelled is not in the ENUM)
            BookingAssign::where('booking_id', $booking->id)->update(['status' => 'rejected']);

            return response()->json([
                'success' => true,
                'message' => 'Booking cancelled successfully'
            ]);
        } catch (\Exception $e) {
            \Log::error('Cancellation error: ' . $e->getMessage());
            return response()->json(['error' => 'Server error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reschedule booking
     */
    public function rescheduleBooking(Request $request, $id)
    {
        $request->validate([
            'new_date' => 'required|date',
            'new_time' => 'required|string'
        ]);

        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Check if already rescheduled
        if ($booking->rescheduled_count >= 1) {
            return response()->json(['error' => 'This booking has already been rescheduled once'], 400);
        }

        // Check if booking is approved and paid
        if ($booking->status !== 'approved' || $booking->payment_status !== 'paid') {
            return response()->json(['error' => 'Only approved and paid bookings can be rescheduled'], 400);
        }

        // Parse original booking date
        $originalDateTime = \Carbon\Carbon::parse($booking->time_slot);

        // Store original date if not already stored
        if (!$booking->original_date) {
            $booking->original_date = $originalDateTime;
        }

        // Parse new date and time
        // Format: new_date is Y-m-d, new_time is H:i
        $timeString = $request->new_time;
        // If time is in format "Y-m-d H:i", extract just the time part
        if (strpos($timeString, ' ') !== false) {
            $timeParts = explode(' ', $timeString);
            $timeString = end($timeParts); // Get the last part (time)
        }
        $newDateTime = \Carbon\Carbon::parse($request->new_date . ' ' . $timeString);
        $now = \Carbon\Carbon::now();

        // Validate: new date must be in the future
        if ($newDateTime->isPast()) {
            return response()->json(['error' => 'New booking date must be in the future'], 400);
        }

        // Validate: new date must be within 7 days from original date
        $daysFromOriginal = $originalDateTime->diffInDays($newDateTime, false);
        if ($daysFromOriginal > 7 || $daysFromOriginal < 0) {
            return response()->json(['error' => 'Rescheduled date must be within 7 days from the original booking date'], 400);
        }

        // Update booking
        $booking->time_slot = $newDateTime->format('Y-m-d H:i:s');
        $booking->rescheduled_count = $booking->rescheduled_count + 1;
        $booking->save();

        // Update booking assigns if any - reset to pending so professional can see it again
        BookingAssign::where('booking_id', $booking->id)
            ->where('status', '!=', 'accepted') // Only reset if not already accepted (or however you want it)
            ->update(['status' => 'pending']);

        return response()->json([
            'success' => true,
            'message' => 'Booking rescheduled successfully',
            'newDateTime' => $newDateTime->format('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get available slots for rescheduling
     */
    public function getAvailableSlots(Request $request, $id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->with('service')
            ->firstOrFail();

        $selectedDate = $request->input('date');

        if (!$selectedDate) {
            return response()->json(['error' => 'Date is required'], 400);
        }

        // Get original booking date
        $originalDateTime = \Carbon\Carbon::parse($booking->time_slot);
        $maxDate = $originalDateTime->copy()->addDays(7)->format('Y-m-d');

        // Validate selected date is within 7 days
        $selectedDateCarbon = \Carbon\Carbon::parse($selectedDate);
        if ($selectedDateCarbon->gt($maxDate) || $selectedDateCarbon->lt($originalDateTime->format('Y-m-d'))) {
            return response()->json(['error' => 'Selected date must be within 7 days from original booking'], 400);
        }

        // Generate available time slots (8 AM to 10 PM, 45-minute intervals)
        $slots = [];
        $startTime = 8 * 60; // 8:00 AM in minutes
        $endTime = 22 * 60; // 10:00 PM in minutes
        $interval = 45; // 45 minutes

        $now = \Carbon\Carbon::now();
        $isToday = $selectedDateCarbon->isToday();

        for ($time = $startTime; $time < $endTime; $time += $interval) {
            $hours = floor($time / 60);
            $minutes = $time % 60;

            $slotDateTime = \Carbon\Carbon::parse($selectedDate . ' ' . sprintf('%02d:%02d', $hours, $minutes));

            // Skip past slots if today
            if ($isToday && $slotDateTime->isPast()) {
                continue;
            }

            $slots[] = [
                'value' => $slotDateTime->format('Y-m-d H:i'),
                'label' => $slotDateTime->format('h:i A'),
                'datetime' => $slotDateTime->format('Y-m-d H:i:s')
            ];
        }

        return response()->json([
            'success' => true,
            'slots' => $slots
        ]);
    }

    /**
     * Submit withdrawal/refund request
     */
    public function submitWithdrawalRequest(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|min:10|max:1000'
        ]);

        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Check if booking is approved and paid
        if ($booking->status !== 'approved' || $booking->payment_status !== 'paid') {
            return response()->json(['error' => 'Only approved and paid bookings can request refund'], 400);
        }

        // Check if already rescheduled - cannot request refund if rescheduled
        if ($booking->rescheduled_count >= 1) {
            return response()->json(['error' => 'You cannot request a refund for a booking that has been rescheduled'], 400);
        }

        // Check if refund request already exists
        $existingRequest = RefundRequest::where('booking_id', $booking->id)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return response()->json(['error' => 'A refund request for this booking is already pending'], 400);
        }

        // Create refund request
        $refundRequest = RefundRequest::create([
            'booking_id' => $booking->id,
            'user_id' => Auth::id(),
            'amount' => $booking->price,
            'reason' => $request->reason,
            'status' => 'pending'
        ]);

        // Notify admin (vedicremedy4u@gmail.com) of the refund request
        \App\Services\AdminNotificationService::notifyRefundRequest($refundRequest);

        return response()->json([
            'success' => true,
            'message' => 'Refund request submitted successfully. Admin will review your request.'
        ]);
    }







}