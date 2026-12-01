<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;  
use App\Models\BookingAssign; // Make sure this model exists
use App\Models\Booking; // Make sure this model exists  
use App\Models\Recording;    
class UserController extends Controller
{
   public function showLoginForm(){
    return view('user.login');
   }
   public function showRegisterForm(){
    return view('user.register');
   }
   public function dashboard()
   {
       $user = Auth::user();
   
       // Total bookings
       $totalBookings = Booking::where('user_id', $user->id)->count();
   
       // Live sessions count
       $liveSessionsCount = BookingAssign::whereHas('booking', function($query) use ($user) {
           $query->where('user_id', $user->id);
       })->count();
   
       // Recorded count
       $userName = $user->name;
       $recordingCount = Recording::where('user_name', $userName)->count();
   
       // Missed sessions (fallback logic)
       $missedSessions = max(0, $totalBookings - ($liveSessionsCount + $recordingCount));
   
       // Monthly orders data (for bar chart)
       $monthlyOrders = Booking::select(
           DB::raw('MONTH(created_at) as month'),
           DB::raw('COUNT(*) as count')
       )
       ->where('user_id', $user->id)
       ->whereYear('created_at', now()->year)
       ->groupBy(DB::raw('MONTH(created_at)'))
       ->pluck('count', 'month');
   
       $ordersData = [];
       for ($i = 1; $i <= 12; $i++) {
           $ordersData[] = $monthlyOrders->get($i, 0);
       }
   
       return view('user.dashboard', compact(
           'totalBookings', 
           'liveSessionsCount', 
           'recordingCount', 
           'missedSessions', 
           'ordersData'
       ));
   }
   

   public function profile() {
    return view('user.profile', ['user' => Auth::user()]);
}

public function updateProfile(Request $request) {
    $user = Auth::user();

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'password' => 'nullable|min:6|confirmed',
    ]);

    $user->name = $request->name;
    $user->email = $request->email;

    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('user.profile')->with('success', 'Profile updated successfully.');
}


public function showUsers()
{
    $users = User::with('bookings')->get(); // Sirf Active Users Fetch Karo //->where('is_active', 1)
    
    return view('admin.users.list', compact('users'));
}
public function editUser($id)
{
    $user = User::findOrFail($id);
    return view('admin.users.edit', compact('user'));
}

public function deleteUser($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->route('admin.users.list')->with('success', 'User deleted successfully.');
}

public function bulkDeleteUsers(Request $request)
{
    $request->validate([
        'user_ids' => 'required|array|min:1',
        'user_ids.*' => 'exists:users,id',
    ], [
        'user_ids.required' => 'Please select at least one user to delete.',
        'user_ids.min' => 'Please select at least one user to delete.',
        'user_ids.*.exists' => 'One or more selected users could not be found.',
    ]);

    $userIds = $request->input('user_ids', []);

    try {
        $deletedCount = 0;
        DB::transaction(function () use ($userIds, &$deletedCount) {
            $users = User::whereIn('id', $userIds)->get();
            foreach ($users as $user) {
                $user->delete();
                $deletedCount++;
            }
        });

        $message = $deletedCount === 1 
            ? '1 user was successfully deleted.' 
            : "{$deletedCount} users were successfully deleted.";

        return redirect()->route('admin.users.list')->with('success', $message);
    } catch (\Exception $e) {
        return redirect()->route('admin.users.list')->with('error', 'Failed to delete selected users: ' . $e->getMessage());
    }
}
public function updateUser(Request $request, $id)
{
    $user = User::findOrFail($id);
    
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $id,
        'phone' => 'nullable|string|max:20',
        'place_of_birth' => 'nullable|string|max:255',
        'date_of_birth' => 'nullable|date',
        'time_of_birth' => 'nullable',
    ]);

    $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'place_of_birth' => $request->place_of_birth,
        'date_of_birth' => $request->date_of_birth,
        'time_of_birth' => $request->time_of_birth,
    ]);

    return redirect()->route('admin.users.list')->with('success', 'User updated successfully.');
}


}
