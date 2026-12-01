<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use App\Rules\ReCaptcha;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    // Store form submission
    public function store(Request $request)
    {
        $request->validateWithBag('newsletter', [
            'email' => 'required|email|unique:newsletter_subscribers,email',
            'g-recaptcha-response' => ['required', new ReCaptcha],
        ], [
            'g-recaptcha-response.required' => 'Please verify that you are not a robot.',
            'email.unique' => 'This email is already subscribed.',
        ]);

        $subscriber = NewsletterSubscriber::create(['email' => $request->email]);

        // Send notification to admin (vedicremedy4u@gmail.com)
        \App\Services\AdminNotificationService::notifyNewsletterSubscription($subscriber);

        return redirect()->back()
            ->with('newsletter_success', 'Thank you for subscribing!')
            ->with('success', 'Thank you for subscribing!');
    }

    // Admin list
    public function index()
    {
        $subscribers = NewsletterSubscriber::latest()->paginate(10);
        return view('admin.newsletter.list', compact('subscribers'));
    }
    public function destroy($id)
{
    $subscriber = NewsletterSubscriber::findOrFail($id);
    $subscriber->delete();

    return redirect()->route('admin.newsletter.list')->with('success', 'Subscriber deleted successfully.');
}

}
