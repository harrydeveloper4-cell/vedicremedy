<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Illuminate\Support\Facades\Auth;

class PackagesController extends Controller
{
    public function list()
    {
        $packages = Package::all();
        return view('admin.packages.list', compact('packages'));
    }

    public function index()
    {
        $packages = Package::where('price', '>', 0)->get();
        return view('pages.packages', compact('packages'));
    }
    public function removeSelectedPackage()
    {

        session()->flush('selected_package_price');

        session()->flush('selected_package_id');
        session()->flush('selected_package_name');

        return back();
    }

    public function checkout($id)
    {
        if (!Auth::check()) {
            return redirect()->route('user.login')->with('error', 'Please login to purchase a package.');
        }

        $package = Package::findOrFail($id);

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = StripeSession::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $package->name,
                        'description' => strip_tags($package->description),
                    ],
                    'unit_amount' => $package->price * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('package.success') . '?session_id={CHECKOUT_SESSION_ID}&package_id=' . $package->id,
            'cancel_url' => route('package.cancel'),
        ]);

        return redirect($session->url);
    }

    public function paypalCheckout($id)
    {
        if (!Auth::check()) {
            return redirect()->route('user.login')->with('error', 'Please login to purchase a package.');
        }

        $package = Package::findOrFail($id);
        $amount = $package->price;
        $user = Auth::user();
        $booking = 'PACKAGE-' . $package->id; // Special ID for package only purchase

        return view('payments.paypal_payment', compact('amount', 'user', 'booking'));
    }

    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');
        $packageId = $request->get('package_id');
        $package = Package::findOrFail($packageId);

        session([
            'selected_package_price' => $package->price,
            'selected_package_id' => $package->id,
            'selected_package_name' => $package->name,
            'package_paid' => true
        ]);

        // Notify admin (vedicremedy4u@gmail.com) of package purchase via Stripe
        \App\Services\AdminNotificationService::notifyPackagePayment($package, Auth::user(), 'Stripe');

        return redirect()->route('pages.select-services', $package->id)->with('success', 'Package purchased successfully! Now you can select your service.');
    }

    public function cancel()
    {
        return redirect()->route('pages.packages')->with('error', 'Package purchase was cancelled.');
    }

    public function showCreate()
    {
        return view('admin.packages.create');
    }

    public function edit($id)
    {
        $package = Package::findOrFail($id);
        return view('admin.packages.edit', compact('package'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'duration' => 'required|integer',
        ]);

        Package::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'duration' => $request->duration,
        ]);

        redirect()->route('admin.packages.list')->with('success', 'Package created successfully!');
    }

    public function delete($id)
    {
        $package = Package::findOrFail($id);
        $package->delete();

        return redirect()->back()->with('success', 'Package deleted successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'duration' => 'required|integer',
        ]);

        $package = Package::findOrFail($id);

        $package->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'duration' => $request->duration,
        ]);

        return redirect()->route('admin.packages.list')->with('success', 'Package updated successfully!');
    }
}
