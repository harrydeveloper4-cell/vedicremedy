<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RefundRequest;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class RefundRequestController extends Controller
{
    /**
     * Display all refund requests for admin
     */
    public function index(Request $request)
    {
        $query = RefundRequest::with(['booking.service', 'user', 'reviewedBy'])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Search functionality
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'LIKE', "%$search%")
                        ->orWhere('email', 'LIKE', "%$search%");
                })
                ->orWhereHas('booking', function ($bookingQuery) use ($search) {
                    $bookingQuery->where('first_name', 'LIKE', "%$search%")
                        ->orWhere('last_name', 'LIKE', "%$search%")
                        ->orWhere('email', 'LIKE', "%$search%");
                })
                ->orWhere('reason', 'LIKE', "%$search%");
            });
        }

        $refundRequests = $query->paginate(15);
        $pendingCount = RefundRequest::where('status', 'pending')->count();

        return view('admin.refund-requests.list', compact('refundRequests', 'pendingCount'));
    }

    /**
     * View refund request details
     */
    public function show($id)
    {
        $refundRequest = RefundRequest::with(['booking.service', 'user', 'reviewedBy'])
            ->findOrFail($id);

        return view('admin.refund-requests.view', compact('refundRequest'));
    }

    /**
     * Approve refund request
     */
    public function approve(Request $request, $id)
    {
        $refundRequest = RefundRequest::findOrFail($id);

        if ($refundRequest->status !== 'pending') {
            return back()->with('error', 'This refund request has already been processed.');
        }

        $refundRequest->status = 'approved';
        $refundRequest->reviewed_by = Auth::guard('admin')->id();
        $refundRequest->reviewed_at = now();
        if ($request->has('admin_notes')) {
            $refundRequest->admin_notes = $request->admin_notes;
        }
        $refundRequest->save();

        // Optionally cancel the booking
        if ($request->has('cancel_booking')) {
            $refundRequest->booking->status = 'cancelled';
            $refundRequest->booking->save();
        }

        return back()->with('success', 'Refund request approved successfully.');
    }

    /**
     * Reject refund request
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'required|string|min:10',
        ]);

        $refundRequest = RefundRequest::findOrFail($id);

        if ($refundRequest->status !== 'pending') {
            return back()->with('error', 'This refund request has already been processed.');
        }

        $refundRequest->status = 'rejected';
        $refundRequest->reviewed_by = Auth::guard('admin')->id();
        $refundRequest->reviewed_at = now();
        $refundRequest->admin_notes = $request->admin_notes;
        $refundRequest->save();

        return back()->with('success', 'Refund request rejected successfully.');
    }
}
