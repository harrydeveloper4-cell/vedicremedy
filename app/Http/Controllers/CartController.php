<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Service;
use App\Models\Booking;
use App\Models\VideoConference;
class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'zodiac_sign' => 'nullable|string',
            'service_type' => 'required|string|in:video_conference,private_meeting',
            'selected_date' => 'required|date',
            'selected_time' => 'required|string',
            'package_price' => 'nullable|numeric',
        ]);

        $zodiacSign = $request->zodiac_sign ?? 'Not Selected';
        $service = Service::findOrFail($request->service_id);

        $price = $request->package_price ?? session('selected_package_price');

        if ($request->service_type == "video_conference") {
            $videoConference = VideoConference::where('service_id', $request->service_id)
                ->whereDate('date', $request->selected_date)
                ->whereTime('time', date('H:i:s', strtotime($request->selected_time)))
                ->first();
            if (!$videoConference) {
                return redirect()->back()->with('error', 'No video conference exists on this date/time.');
            }
            $price = $videoConference->price;
        }

        // Handle Image: Default from hidden field OR uploaded file
        $imagePath = $request->input('icon_image'); // Default hidden image URL

        if (in_array($service->slug, ['palm-reading', 'palm-reading-remedy']) && !$request->hasFile('service_image')) {
            return redirect()->back()->with('error', 'Palm image is required for this service.');
        }

        if ($request->hasFile('service_image')) {
            $file = $request->file('service_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('uploads/palm_readings', $filename, 'public');
            $imagePath = 'public/' . $path;
        }

        // Check if user is logged in and it's their first booking
        $user = Auth::user();
        $isFirstBooking = false;
        if ($user) {
            $previousBookings = Booking::where('user_id', $user->id)->count();
            if ($previousBookings === 0) {
                $isFirstBooking = true;
                $price = 0;
            }
        }

        // Store in session cart
        $cart = Session::get('cart', []);
        $cart[] = [
            'service_id' => $service->id,
            'service_type' => ucfirst(str_replace('_', ' ', $request->service_type)),
            'name' => $service->name,
            'price' => $price,
            'day' => $request->selected_date,
            'time_slot' => $request->selected_time,
            'zodiac_sign' => $zodiacSign,
            'is_free' => $isFirstBooking,
            'image_path' => $imagePath, // Standardized key
            'image' => $imagePath,      // Backward compatibility backup
        ];

        Session::put('cart', $cart);
        return redirect()->route('cart.view')->with('success_cart', 'Service added to cart!');
    }
    public function viewCart()
    {
        $cart = Session::get('cart', []);
        // Total price calculate karein
        $total = array_sum(array_column($cart, 'price'));
        return view('cart.view', compact('cart', 'total'));
    }
    public function removeFromCart($index)
    {
        $cart = Session::get('cart', []);
        if (isset($cart[$index])) {
            unset($cart[$index]);
            $cart = array_values($cart); // Reset indexes
            Session::put('cart', $cart);
        }
        // Agar cart empty ho jaye toh cart aur package session remove kar dein
        if (empty($cart)) {
            Session::forget('cart');
            Session::forget('selected_package_price');
            Session::forget('selected_package_name');
        }
        return redirect()->route('cart.view')->with('success', 'Item removed from cart.');
    }
    public function fetchConference(Request $request)
    {
        if ($request->service_type == "video_conference") {
            $videoConferences = VideoConference::where('service_id', $request->service_id)
                ->get(['date', 'time', 'description']);
            if ($videoConferences->isEmpty()) {
                return response()->json([
                    'message' => 'No available video conference slots found.',
                    'available' => false
                ], 404);
            }
            return response()->json([
                'message' => 'Available slots found.',
                'available' => true,
                'slots' => $videoConferences
            ]);
        }
        return response()->json(['message' => 'Invalid service type.'], 400);
    }
}