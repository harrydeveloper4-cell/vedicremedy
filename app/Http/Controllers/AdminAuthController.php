<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use Illuminate\Support\Facades\Password;
use App\Models\Booking;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Service;
class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        // Validate Email & Password
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('admin')->attempt($credentials, $request->remember)) {
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Incorrect email or password.'])->withInput($request->only('email'));
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }

    public function showDashboard()
    {
        // Get last 7 days' bookings for line chart
        $bookings = Booking::select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->whereBetween('created_at', [Carbon::now()->subDays(6), Carbon::now()])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'asc')
            ->get();
    
        $dates = $bookings->pluck('date');
        $counts = $bookings->pluck('count');
    
        // **Service Wise Booking Count for Doughnut Chart**
        $serviceBookings = Booking::with('service')
            ->select('service_id', DB::raw('COUNT(*) as count'))
            ->groupBy('service_id')
            ->orderByDesc('count')
            ->get();
    
        $serviceNames = $serviceBookings->map(function ($booking) {
            return $booking->service->name ?? 'Unknown Service';
        });
    
        $serviceCounts = $serviceBookings->pluck('count');
    
        // ✅ **Total Earnings Calculation**
        // 1. Active users (who paid $50 each)
        $activeUserEarnings = User::where('is_active', true)->count() * 50;
    
        // 2. Paid bookings total price
        $bookingEarnings = Booking::where('payment_status', 'paid')
            ->join('services', 'bookings.service_id', '=', 'services.id')
            ->sum('services.price');

            $upcomingAppointments = Booking::where('date', '>=', Carbon::now()->toDateString())
    ->where('date', '<=', Carbon::now()->addDays(7)->toDateString())
    ->count();

    
        // ✅ Final total earnings
        $totalEarnings = $activeUserEarnings + $bookingEarnings;
        $totalBookings = Booking::count();

        // ✅ Accepted Bookings (Assume 'status' column exists in Booking table and 'accepted' status store hota hai)
$acceptedBookings = Booking::where('status', 'accepted')->count();

// ✅ Booking Acceptance Rate Calculation
$bookingAcceptanceRate = $totalBookings > 0 ? round(($acceptedBookings / $totalBookings) * 100, 2) : 0;

// Return data to view
return view('admin.dashboard', compact('dates', 'counts', 'serviceNames', 'serviceCounts', 'totalEarnings', 'totalBookings', 'upcomingAppointments', 'bookingAcceptanceRate'));



    }
    
    


    public function showProfile()
    {
        return view('admin.profile', ['admin' => Auth::guard('admin')->user()]);
    }

    public function updateProfile(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:admins,email,'.$admin->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $admin->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $admin->password,
        ]);

        return redirect()->route('admin.profile')->with('success', 'Profile updated successfully!');
    }

    /**
     * Show pending professional applications.
     */
    public function showProfessionalApplications()
    {
        $applications = \App\Models\ProfessionalApplication::with('professionalAccount')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('admin.professional-applications', compact('applications'));
    }

    public function viewApplication($id)
    {
        $application = \App\Models\ProfessionalApplication::with('professionalAccount')->findOrFail($id);
        return response()->json($application);
    }

    public function approveApplication($id)
    {
        $application = \App\Models\ProfessionalApplication::with('professionalAccount')->findOrFail($id);
        
        // Update application status
        $application->status = 'approved';
        $application->reviewed_by = Auth::guard('admin')->id();
        $application->reviewed_at = now();
        $application->save();
        
        // Update professional account status
        $professional = $application->professionalAccount;
        $professional->status = 'active';
        $professional->save();
        
        // Send approval email
        // Note: We need to update sendApprovalEmail to accept ProfessionalAccount object
        $this->sendApprovalEmail($professional);
        
        return redirect()->route('admin.professional-applications')
            ->with('success', 'Professional application approved successfully!');
    }

    public function rejectApplication(Request $request, $id)
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:1000',
        ]);
        
        $application = \App\Models\ProfessionalApplication::with('professionalAccount')->findOrFail($id);
        
        // Update application status
        $application->status = 'rejected';
        $application->admin_notes = $request->admin_notes;
        $application->reviewed_by = Auth::guard('admin')->id();
        $application->reviewed_at = now();
        $application->save();
        
        // Update professional account status
        $professional = $application->professionalAccount;
        $professional->status = 'rejected';
        $professional->save();
        
        // Send rejection email
        $this->sendRejectionEmail($professional, $request->admin_notes);
        
        return redirect()->route('admin.professional-applications')
            ->with('success', 'Professional application rejected.');
    }

    /**
     * Send approval email to professional.
     */
    private function sendApprovalEmail($professional)
    {
        try {
            \Illuminate\Support\Facades\Mail::to($professional->email)->send(new \App\Mail\ProfessionalApproved($professional));
        } catch (\Exception $e) {
            // Log the error or handle it gracefully
            \Illuminate\Support\Facades\Log::error('Failed to send approval email: ' . $e->getMessage());
        }
    }

    /**
     * Send rejection email to applicant.
     */
    private function sendRejectionEmail($professional, $reason = null)
    {
        try {
            \Illuminate\Support\Facades\Mail::to($professional->email)->send(new \App\Mail\ProfessionalRejected($professional, $reason));
        } catch (\Exception $e) {
            // Log the error or handle it gracefully
            \Illuminate\Support\Facades\Log::error('Failed to send rejection email: ' . $e->getMessage());
        }
    }

     // Show Forgot Password Form
     public function showForgotPasswordForm()
     {
         return view('admin.auth.forgot-password');
     }
 
     // Handle Forgot Password Request
     public function sendResetLink(Request $request)
     {
         $request->validate([
             'email' => 'required|email|exists:admins,email',
         ]);
 
         $status = Password::broker('admins')->sendResetLink($request->only('email'));
 
         return $status === Password::RESET_LINK_SENT
             ? back()->with(['status' => __($status)])
             : back()->withErrors(['email' => __($status)]);
     }
 
     // Show Reset Password Form
     public function showResetForm($token)
     {
         return view('admin.auth.reset-password', ['token' => $token]);
     }
 
     // Handle Password Reset
     public function resetPassword(Request $request)
     {
         $request->validate([
             'email' => 'required|email|exists:admins,email',
             'password' => 'required|min:6|confirmed',
             'token' => 'required'
         ]);
 
         $status = Password::broker('admins')->reset(
             $request->only('email', 'password', 'password_confirmation', 'token'),
             function ($admin, $password) {
                 $admin->password = Hash::make($password);
                 $admin->save();
             }
         );
 
         return $status === Password::PASSWORD_RESET
             ? redirect()->route('admin.login')->with('status', __($status))
             : back()->withErrors(['email' => [__($status)]]);
     }
}
