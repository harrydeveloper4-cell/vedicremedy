<?php

namespace App\Http\Controllers;
use App\Models\BookingAssign;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ProfessionalAccount;
use Illuminate\Support\Facades\Hash;

class ProfessionalAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('professional.login');
    }

    public function login(Request $request)
    {
        // Validate Email & Password
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Check account status
        $professional = ProfessionalAccount::where('email', $request->email)->first();
        if ($professional) {
            if ($professional->status === 'pending') {
                return back()->withErrors(['email' => 'Your account is under review. Please wait for admin approval.'])->withInput($request->only('email'));
            }
            if ($professional->status === 'rejected') {
                return back()->withErrors(['email' => 'Your application was rejected.'])->withInput($request->only('email'));
            }
        }

        $credentials = $request->only('email', 'password');

        if (Auth::guard('professional')->attempt($credentials, $request->remember)) {
            return redirect()->route('professional.dashboard')->with('success', 'Welcome!');
        }

        return back()->withErrors(['email' => 'Invalid Credentials'])->withInput($request->only('email'));
    }

    public function dashboard()
    {
        $professionalId = Auth::id();
    
        // Assigned bookings count
        $assignedBookingCount = BookingAssign::where('professional_id', $professionalId)->count();
    
        return view('professional.dashboard', compact('assignedBookingCount'));
    }
   

    public function logout()
    {
        Auth::guard('professional')->logout();
        return redirect()->route('professional.login')->with('success', 'Logged out!');
    }


    public function showProfile()
    {
        return view('professional.profile');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'expertise' => 'required|string|max:255',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $professional = auth()->user(); // Current logged-in professional

        $professional->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone_number' => $request->phone_number,
            'expertise' => $request->expertise,
            'password' => $request->password ? Hash::make($request->password) : $professional->password,
        ]);

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }
}
