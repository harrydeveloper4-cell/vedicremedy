<?php
namespace App\Http\Controllers;
use Carbon\Carbon;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\HoroscopeBooking; // Model ko import karna mat bhoolna
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $userData = Auth::user();
        $cart = Session::get('cart', []);
        $imagePath = $cart[0]['image_path'] ?? null;
        return view('pages.checkout', compact('userData', 'imagePath'));
    }

    public function processCheckout(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'message' => 'nullable|string',
            'cart' => 'required|array|min:1',
            'cart.*.service_id' => 'required|integer|exists:services,id',
            'cart.*.service_name' => 'required|string',
            'cart.*.service_type' => 'nullable|string',
            'cart.*.day' => 'required|string',
            'cart.*.time_slot' => 'required|string',
            'cart.*.price' => 'nullable|numeric|min:0',
            'cart.*.zodiac_sign' => 'nullable|string',
        ]);

        // Ensure cart exists and is not empty
        if (!isset($request->cart) || count($request->cart) == 0) {
            return redirect()->route('cart.view')->with('error', 'Your cart is empty.');
        }

        $booking = [];
        foreach ($request->cart as $item) {
            $book = Booking::create([
                'user_id' => Auth::id(),
                'service_id' => $item['service_id'],
                'service_name' => $item['service_name'],
                'service_type' => $item['service_type'] ?? 'Not Selected',
                'day' => $item['day'],
                'time_slot' => $item['time_slot'],
                'price' => $item['price'],
                'date' => now()->format('Y-m-d'),
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'city' => $request->city,
                'state' => $request->state,
                'message' => $request->message,
                'status' => 'pending',
                'payment_status' => 'paid',
                'image_path' => $item['image_path'] ?? null, // ✅ Add this line
            ]);

            $bookingIds[] = $book->id;

            if ($item['service_name'] == 'Horoscope Remedy') {
                $timeSlot = trim(str_replace($item['day'], '', $item['time_slot']));

                try {
                    $formattedTime = Carbon::parse($item['day'] . ' ' . $timeSlot)->format('Y-m-d H:i:s');

                    HoroscopeBooking::create([
                        'user_id' => Auth::id(),
                        'service_id' => $item['service_id'],
                        'zodiac_sign' => $item['zodiac_sign'] ?? null,
                        'time_slot' => $formattedTime,
                    ]);
                } catch (\Exception $e) {
                    return back()->withErrors(['error' => "Date Error: " . $e->getMessage()]);
                }
            }
        }
        $booking = implode('-', $bookingIds);

        // Total price calculate karo
        $amount = collect($request->cart)->sum('price'); // Convert to cents

        // If package was already paid, set amount to 0
        if (session('package_paid')) {
            $amount = 0;
        }

        try {
            if ($amount <= 0) {
                Session::forget('cart');
                $bookedRecords = Booking::whereIn('id', $bookingIds)->get();
                $packageName = session('selected_package_name');
                $packagePrice = session('selected_package_price') ?? 0;
                \App\Services\AdminNotificationService::notifyBookingPayment(
                    $bookedRecords,
                    Auth::user(),
                    $packageName ? ("Package: " . $packageName) : "Pre-paid Package",
                    $packagePrice
                );
                return redirect()->route('thankyou')->with('success', 'Your booking is confirmed!');
            } else {
                $user = Auth::user();
                $booking = implode('-', $bookingIds);

                if ($request->payment_method == 'paypal') {
                    return view('payments.paypal_payment', compact('amount', 'user', 'booking'));
                } else {
                    // Default to Stripe
                    try {
                        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

                        $stripe = \Stripe\PaymentIntent::create([
                            'amount' => $amount * 100,
                            'currency' => 'usd',
                            'automatic_payment_methods' => [
                                'enabled' => true,
                            ],
                            'transfer_group' => "ORDER_" . uniqid(),
                        ]);

                        $secret = $stripe->client_secret;
                        return view('payments.service_payment', compact('secret', 'amount', 'user', 'booking'));

                    } catch (\Exception $e) {
                        return back()->withErrors(['error' => 'Stripe Error: ' . $e->getMessage()]);
                    }
                }
            }
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Payment Error: ' . $e->getMessage()]);
        }
    }
}
