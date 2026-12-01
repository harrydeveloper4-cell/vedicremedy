<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index()
    {
        // Show approved reviews
        $reviews = Review::where('is_approved', true)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pages.reviews', compact('reviews'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10|max:1000',
        ]);

        $review = Review::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'email' => $request->email,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => false, // Reviews need admin approval
        ]);

        // Notify admin (vedicremedy4u@gmail.com) of the submitted review
        \App\Services\AdminNotificationService::notifyReviewSubmitted($review);

        return redirect()->route('reviews')->with('success', 'Thank you for your review! It will be published after admin approval.');
    }
}
