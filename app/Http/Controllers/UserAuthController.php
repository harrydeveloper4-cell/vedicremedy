<?php

namespace App\Http\Controllers;
// use Stripe\Stripe;
use Stripe\PaymentIntent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Stripe;

use Illuminate\Support\Facades\Mail;

class UserAuthController extends Controller
{
   
   // Show Register Form
public function showRegisterForm()
{
    if (Auth::check()) {
        return redirect()->route('user.dashboard'); // Agar user logged in hai toh direct dashboard bhej do
    }

    return view('user.register'); // Nahi toh register page dikhao
}



// public function register(Request $request)
//     {
//         $request->validate([
//             'name' => 'required',
//             'email' => 'required|email|unique:users',
//             'password' => 'required|min:6|confirmed',
//             'password_confirmation' => 'required',
//             'phone' => 'nullable|string',
//             'place_of_birth' => 'nullable|string',
//             'date_of_birth' => 'nullable|date',
//             'time_of_birth' => 'nullable',
//         ]);

//         $user = User::create([
//             'name' => $request->name,
//             'email' => $request->email,
//             'password' => bcrypt($request->password),
//             'phone' => $request->phone,
//             'place_of_birth' => $request->place_of_birth,
//             'date_of_birth' => $request->date_of_birth,
//             'time_of_birth' => $request->time_of_birth,
//         ]);
//         $amount = 50;
//         try {
//             Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
                
//             $stripe = \Stripe\PaymentIntent::create([
//                 'amount' => $amount,
//                 'currency' => 'usd',
//                 'transfer_group' => "ORDER_95",
//             ]);
//             $secret = $stripe->client_secret;
//             return view('payments.payment')->with('notify_success','Payment Charged!')->with(compact('secret', 'amount', 'user'));

    
//         } catch (\Exception $e) {
//             return back()->withErrors(['error' => 'Payment Error: ' . $e->getMessage()]);
//         }

        
//     }

    public function register(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'password_confirmation' => 'required',
            'phone' => 'nullable|string',
            'place_of_birth' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'time_of_birth' => 'nullable',
        ]);
    
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'phone' => $request->phone,
            'place_of_birth' => $request->place_of_birth,
            'date_of_birth' => $request->date_of_birth,
            'time_of_birth' => $request->time_of_birth,
        ]);
    
    
        Auth::login($user);
    

        $to = $user->email;
        $subject = "Welcome Aboard - " . config('app.name');
        $link = route('pages.packages');
    
        $message = "
    <html>
    <head>
        <title>Welcome to " . config('app.name') . "</title>
    </head>

    <body style='margin:0;padding:0;background:#f4f4f4;font-family:Arial,sans-serif;'>

        <div style='max-width:600px;margin:40px auto;background:#ffffff;
                    border-radius:10px;padding:40px;border:1px solid #eeeeee;'>

            <h2 style='color:#2c3e50;'>Welcome Aboard, {$request->name}! 🎉</h2>

            <p style='font-size:16px;color:#555;line-height:1.6;'>
                Thank you for registering with us.
                We’re excited to have you on board.
            </p>

            <p style='font-size:16px;color:#555;line-height:1.6;'>
                Explore our exclusive packages:
            </p>

            <p style='margin:30px 0;'>
                <a href='{$link}'
                   style='background:#28a745;
                          color:#ffffff;
                          padding:12px 25px;
                          text-decoration:none;
                          border-radius:5px;
                          display:inline-block;'>
                    View Packages
                </a>
            </p>

            <p style='font-size:16px;color:#555;line-height:1.6;'>
                We look forward to serving you with the best of our
                natural and holistic remedies.
            </p>

            <br>

            <p style='font-size:15px;color:#333;'>
                Best Regards,<br>
                <strong>Vedic Remedy Team</strong>
            </p>

            <hr style='margin:30px 0;border:none;border-top:1px solid #eee;'>

            <div style='text-align:center;font-size:13px;color:#999;'>

                <p>
                    <a href='https://vedicremedy.net/terms-and-conditions'
                       target='_blank'
                       style='color:#666;text-decoration:none;'>
                        Terms & Conditions
                    </a>
                    |
                    <a href='https://vedicremedy.net/privacy-policy'
                       target='_blank'
                       style='color:#666;text-decoration:none;'>
                        Privacy Policy
                    </a>
                </p>

                <p>
                    © " . date('Y') . " Vedic Remedy. All rights reserved.
                </p>

            </div>
        </div>

    </body>
    </html>
    ";
    
        $headers  = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: noreply@demo-weblink.com" . "\r\n";
    
        $logFile = storage_path('logs/email.log');

        try {
            Mail::html($message, function ($mail) use ($to, $subject) {
                $mail->to($to)
                     ->subject($subject)
                     ->replyTo('vedicremedy4u@gmail.com', 'Vedic Remedy');
            });

            file_put_contents($logFile,
                "[" . now() . "] ✅ Mail sent successfully to {$user->email}\n",
                FILE_APPEND
            );
        } catch (\Throwable $e) {
            file_put_contents($logFile, "[" . now() . "] 📧 Exception while sending mail to {$user->email}: " . $e->getMessage() . "\n", FILE_APPEND);
            \Illuminate\Support\Facades\Log::error("User welcome email failed: " . $e->getMessage());
        }

        // Notify admin (vedicremedy4u@gmail.com) of the new user sign up
        \App\Services\AdminNotificationService::notifyUserRegistration($user);

        return redirect()->route('user.dashboard')
            ->with('success', 'Registration successful! Welcome to your dashboard.');
    }



  
   // Show Login Form
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('user.dashboard'); // Agar user logged in hai toh redirect
        }
        
        return view('user.login'); // Agar login nahi toh login page dikhaye
    }


    // Handle User Login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Check if user exists
        $user = User::where('email', $request->email)->first();
        
        if ($user) {
            // Check if user is a pending professional
            if ($user->role === 'professional_pending' || $user->status === 'pending') {
                return back()->with('error', 'Your professional account is under review. You will receive an email once your application is approved.');
            }
            
            // Check if user's application was rejected
            if ($user->status === 'rejected') {
                $application = $user->professionalApplication;
                $message = 'Your professional application was rejected.';
                if ($application && $application->admin_notes) {
                    $message .= ' Reason: ' . $application->admin_notes;
                }
                return back()->with('error', $message);
            }
        }

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {
            return redirect()->route('disclaimer')->with('success', 'Login Successful!');
            //return redirect()->route('user.dashboard')->with('success', 'Login Successful!');
        }

        return back()->with('error', 'Invalid Email or Password');
    }

    // Handle User Logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('success', 'Logged out successfully!');
    }
}
