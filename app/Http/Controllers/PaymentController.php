<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Booking;

class PaymentController extends Controller
{
    public function showPaymentForm()
    {
        return view('payments.payment');
    }

    
   public function order_submit()
{
    if(isset($_GET['booking_id'])){
        if (str_starts_with($_GET['booking_id'], 'PACKAGE-')) {
            $packageId = str_replace('PACKAGE-', '', $_GET['booking_id']);
            $package = \App\Models\Package::findOrFail($packageId);
            
            session([
                'selected_package_price' => $package->price,
                'selected_package_id' => $package->id,
                'selected_package_name' => $package->name,
                'package_paid' => true
            ]);

            // Notify admin (vedicremedy4u@gmail.com) of package purchase via PayPal
            \App\Services\AdminNotificationService::notifyPackagePayment($package, Auth::user(), 'PayPal');
            
            return redirect()->route('pages.select-services', $package->id)->with('success', 'Package purchased successfully! Now you can select your service.');
        }

        $bookingIds = explode('-', $_GET['booking_id']);
        
        if (isset($_GET['redirect_status']) && $_GET['redirect_status'] === 'succeeded') {
            $bookings = Booking::whereIn('id', $bookingIds)->get();
            foreach($bookings as $book){
                $book->update([
                    'payment_status' => 'paid'
                ]);
            }

            // ✅ Cart session clear karna
            session()->forget('cart');

            // Notify admin (vedicremedy4u@gmail.com) of booking payment
            $paymentMethod = isset($_GET['payment_intent']) ? 'Stripe' : 'PayPal';
            $paidAmount = isset($_GET['amount']) ? floatval($_GET['amount']) : null;
            \App\Services\AdminNotificationService::notifyBookingPayment($bookings, Auth::user(), $paymentMethod, $paidAmount);

            return redirect()->route('thankyou')->with('success', 'Payment Successful! Welcome to your dashboard.');
        } else {
            return back()->withErrors(['error' => 'Payment failed, please try again.']);
        }
    } else {
        if (isset($_GET['redirect_status']) && $_GET['redirect_status'] === 'succeeded') {
            $user = User::where('id', $_GET['user_id'])->first();
            if ($user) {
                $user->is_active = 1;
                $user->save();
                Auth::login($user);

                // Notify admin of user activation payment
                \App\Services\AdminNotificationService::send(
                    "[Payment Received] User Activation ($50.00) for {$user->name}",
                    [
                        'badgeText' => 'Activation Payment',
                        'badgeBg' => '#059669',
                        'heading' => 'Account Activation Payment Received',
                        'subheading' => "User {$user->name} has completed their account activation payment.",
                        'details' => [
                            'User Name' => $user->name,
                            'User Email' => $user->email,
                            'User Phone' => $user->phone ?? 'Not provided',
                            'Amount' => '$50.00 USD',
                            'Payment Status' => 'Paid / Succeeded',
                            'Time' => now()->format('M d, Y h:i A T'),
                        ],
                        'actionText' => 'View Users in Admin',
                        'actionUrl' => route('admin.users.list'),
                    ],
                    $user->email,
                    $user->name
                );
            }

            // ✅ Cart clear karna (Agar is case me bhi required ho)
            session()->forget('cart'); 

            return redirect()->route('thankyou')->with('success', 'Payment Successful! Welcome to your dashboard.');
        } else {
            return back()->withErrors(['error' => 'Payment failed, please try again.']);
        }
    }
}


    public function processPayment(Request $request)
    {
        $request->validate([
            'payment_method' => 'required',
        ]);

        try {
            Stripe::setApiKey(env('STRIPE_SECRET'));

            $paymentIntent = PaymentIntent::create([
                'amount' => 5000, // $50 = 5000 cents
                'currency' => 'usd',
                'automatic_payment_methods' => [
                    'enabled' => true,
                ],
            ]);

            if ($paymentIntent->status === 'succeeded') {
                $user = User::where('id', $request->user_id)->first();
                if ($user) {
                    $user->is_active = 1;
                    $user->save();
                    Auth::login($user);

                    // Notify admin
                    \App\Services\AdminNotificationService::send(
                        "[Payment Received] User Activation ($50.00) for {$user->name}",
                        [
                            'badgeText' => 'Activation Payment',
                            'badgeBg' => '#059669',
                            'heading' => 'Account Activation Payment Received',
                            'subheading' => "User {$user->name} has completed their account activation payment.",
                            'details' => [
                                'User Name' => $user->name,
                                'User Email' => $user->email,
                                'User Phone' => $user->phone ?? 'Not provided',
                                'Amount' => '$50.00 USD',
                                'Payment Status' => 'Paid / Succeeded',
                                'Time' => now()->format('M d, Y h:i A T'),
                            ],
                            'actionText' => 'View Users in Admin',
                            'actionUrl' => route('admin.users.list'),
                        ],
                        $user->email,
                        $user->name
                    );
                }
                return redirect()->route('user.dashboard')->with('success', 'Payment Successful! Welcome to your dashboard.');
            } else {
                return back()->withErrors(['error' => 'Payment failed, please try again.']);
            }

        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Payment Error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Payment Error: ' . $e->getMessage()]);
        }
    }
}
