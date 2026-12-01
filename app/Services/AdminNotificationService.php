<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\ProfessionalAccount;
use App\Models\ProfessionalApplication;
use App\Models\Package;
use App\Models\Contact;
use App\Models\NewsletterSubscriber;
use App\Models\RefundRequest;
use App\Models\Review;

class AdminNotificationService
{
    /**
     * Get the configured admin notification email address.
     */
    public static function getAdminEmail(): string
    {
        return config('mail.admin_address') ?: env('ADMIN_NOTIFICATION_EMAIL', 'vedicremedy4u@gmail.com');
    }

    /**
     * Generic sender for admin notifications with robust error handling and logging.
     */
    public static function send(string $subject, array $viewData, ?string $replyToEmail = null, ?string $replyToName = null): bool
    {
        $to = self::getAdminEmail();
        $viewData['subject'] = $subject;

        try {
            Mail::send('emails.admin-notification', $viewData, function ($mail) use ($to, $subject, $replyToEmail, $replyToName) {
                $mail->to($to)
                     ->subject($subject);

                if (!empty($replyToEmail)) {
                    $mail->replyTo($replyToEmail, $replyToName ?: $replyToEmail);
                }
            });

            self::logEmail("✅ Admin notification sent to {$to} | Subject: {$subject}");
            return true;
        } catch (\Throwable $e) {
            self::logEmail("❌ Failed sending admin notification to {$to} | Subject: {$subject} | Error: " . $e->getMessage());
            Log::error("AdminNotificationService Error: " . $e->getMessage(), ['exception' => $e]);
            return false;
        }
    }

    /**
     * Log email activity to storage/logs/email.log
     */
    protected static function logEmail(string $message): void
    {
        $logFile = storage_path('logs/email.log');
        @file_put_contents(
            $logFile,
            "[" . now()->format('Y-m-d H:i:s') . "] " . $message . "\n",
            FILE_APPEND
        );
    }

    /**
     * 1. Notify admin of a new User Registration (Sign up).
     */
    public static function notifyUserRegistration(User $user): bool
    {
        $subject = "[New User Sign Up] {$user->name} registered on Vedic Remedy";
        $viewData = [
            'badgeText' => 'New User Sign Up',
            'badgeBg' => '#2563eb', // Blue
            'heading' => 'A New User Has Registered',
            'subheading' => 'A new user has just created an account on the Vedic Remedy platform.',
            'details' => [
                'Full Name' => $user->name,
                'Email Address' => $user->email,
                'Phone Number' => $user->phone ?? 'Not provided',
                'Place of Birth' => $user->place_of_birth ?? 'Not provided',
                'Date of Birth' => $user->date_of_birth ? date('M d, Y', strtotime($user->date_of_birth)) : 'Not provided',
                'Time of Birth' => $user->time_of_birth ?? 'Not provided',
                'Registration Time' => now()->format('M d, Y h:i A T'),
            ],
            'actionText' => 'View Registered Users in Admin',
            'actionUrl' => route('admin.users.list'),
        ];

        return self::send($subject, $viewData, $user->email, $user->name);
    }

    /**
     * 2. Notify admin of a new Professional Sign Up / Application.
     */
    public static function notifyProfessionalRegistration(ProfessionalAccount $professional, ?ProfessionalApplication $application = null): bool
    {
        $fullName = trim($professional->first_name . ' ' . $professional->last_name);
        $subject = "[New Professional Application] {$fullName} applied on Vedic Remedy";

        $docCount = 0;
        if ($application && !empty($application->documents)) {
            $docCount = is_array($application->documents) ? count($application->documents) : 1;
        }

        $viewData = [
            'badgeText' => 'Professional Sign Up',
            'badgeBg' => '#7c3aed', // Purple
            'heading' => 'New Professional Application Received',
            'subheading' => 'A new practitioner/professional has registered and submitted their application for admin approval.',
            'details' => [
                'Professional Name' => $fullName,
                'Email Address' => $professional->email,
                'Phone Number' => $professional->phone_number ?? 'Not provided',
                'Profession / Expertise' => $professional->expertise ?? 'Not provided',
                'Experience' => $professional->experience ? ($professional->experience . ' years / details') : 'Not provided',
                'Uploaded Documents' => $docCount > 0 ? "{$docCount} document(s) uploaded" : 'None',
                'Application Status' => 'Pending Review',
                'Submitted Time' => now()->format('M d, Y h:i A T'),
            ],
            'actionText' => 'Review Professional Application',
            'actionUrl' => route('admin.professional-applications'),
        ];

        return self::send($subject, $viewData, $professional->email, $fullName);
    }

    /**
     * 3. Notify admin of Booking Payments (Stripe, PayPal, or Package-covered).
     */
    public static function notifyBookingPayment($bookings, $user = null, string $paymentMethod = 'Stripe', $totalAmount = null): bool
    {
        if (empty($bookings)) {
            return false;
        }

        if (!is_iterable($bookings)) {
            $bookings = [$bookings];
        }

        $firstBooking = $bookings[0] ?? null;
        if (!$firstBooking) {
            return false;
        }

        $customerName = trim(($firstBooking->first_name ?? '') . ' ' . ($firstBooking->last_name ?? ''));
        if (empty($customerName) && $user) {
            $customerName = $user->name;
        }
        $customerEmail = $firstBooking->email ?? ($user->email ?? 'N/A');
        $customerPhone = $firstBooking->phone ?? ($user->phone ?? 'N/A');

        $calculatedTotal = 0;
        $items = [];
        foreach ($bookings as $b) {
            $price = floatval($b->price ?? 0);
            $calculatedTotal += $price;
            $items[] = [
                'service_name' => $b->service_name ?? ($b->service->name ?? 'Remedy Service'),
                'service_type' => $b->service_type ?? 'Standard',
                'day' => $b->day ?? '',
                'time_slot' => $b->time_slot ?? '',
                'price' => $price,
            ];
        }

        $amountToDisplay = $totalAmount !== null ? floatval($totalAmount) : $calculatedTotal;

        $subject = "[Payment Received] $" . number_format($amountToDisplay, 2) . " from {$customerName} ({$paymentMethod})";

        $viewData = [
            'badgeText' => 'Payment Received',
            'badgeBg' => '#059669', // Green
            'heading' => 'Booking Payment Confirmed ($' . number_format($amountToDisplay, 2) . ')',
            'subheading' => 'A customer has completed payment for booking inquiry sessions.',
            'details' => [
                'Customer Name' => $customerName,
                'Email Address' => $customerEmail,
                'Phone Number' => $customerPhone,
                'Location' => trim(($firstBooking->city ?? '') . ', ' . ($firstBooking->state ?? ''), ', ') ?: 'Not provided',
                'Total Amount Paid' => '$' . number_format($amountToDisplay, 2) . ' USD',
                'Payment Method' => $paymentMethod,
                'Payment Status' => 'Paid / Succeeded',
                'Booking Count' => count($items) . ' session(s)',
                'Customer Notes' => $firstBooking->message ?? 'No special notes',
                'Payment Time' => now()->format('M d, Y h:i A T'),
            ],
            'items' => $items,
            'actionText' => 'View Bookings in Admin',
            'actionUrl' => route('admin.booking.list'),
        ];

        return self::send($subject, $viewData, $customerEmail, $customerName);
    }

    /**
     * 4. Notify admin of Package Purchases.
     */
    public static function notifyPackagePayment(Package $package, $user = null, string $paymentMethod = 'Stripe'): bool
    {
        $customerName = $user ? $user->name : 'Customer';
        $customerEmail = $user ? $user->email : 'N/A';
        $customerPhone = $user ? ($user->phone ?? 'N/A') : 'N/A';
        $price = floatval($package->price ?? 0);

        $subject = "[Package Payment] $" . number_format($price, 2) . " - {$package->name} ({$paymentMethod})";

        $viewData = [
            'badgeText' => 'Package Purchased',
            'badgeBg' => '#d97706', // Amber
            'heading' => 'New Package Purchase Confirmed',
            'subheading' => "A customer has successfully purchased the '{$package->name}' package.",
            'details' => [
                'Package Name' => $package->name,
                'Package Price' => '$' . number_format($price, 2) . ' USD',
                'Duration' => $package->duration ? ($package->duration . ' Days') : 'N/A',
                'Customer Name' => $customerName,
                'Customer Email' => $customerEmail,
                'Customer Phone' => $customerPhone,
                'Payment Method' => $paymentMethod,
                'Payment Status' => 'Paid',
                'Purchase Time' => now()->format('M d, Y h:i A T'),
            ],
            'actionText' => 'View Packages in Admin',
            'actionUrl' => route('admin.packages.list'),
        ];

        return self::send($subject, $viewData, $customerEmail, $customerName);
    }

    /**
     * 5. Notify admin of Contact Inquiries (Information).
     */
    public static function notifyContactInquiry(Contact $contact): bool
    {
        $subject = "[Contact Inquiry] Message from {$contact->name}";

        $viewData = [
            'badgeText' => 'Contact Inquiry',
            'badgeBg' => '#0284c7', // Sky Blue
            'heading' => 'New Contact Form Inquiry',
            'subheading' => 'A visitor has submitted an inquiry through the Contact Us page.',
            'details' => [
                'Sender Name' => $contact->name,
                'Email Address' => $contact->email,
                'Phone Number' => $contact->phone ?? 'Not provided',
                'Message / Query' => $contact->message ?? 'No message provided',
                'Submitted Time' => now()->format('M d, Y h:i A T'),
            ],
            'actionText' => 'View Inquiries in Admin',
            'actionUrl' => route('admin.contact.list'),
        ];

        return self::send($subject, $viewData, $contact->email, $contact->name);
    }

    /**
     * 6. Notify admin of Newsletter Subscriptions (Information).
     */
    public static function notifyNewsletterSubscription(NewsletterSubscriber $subscriber): bool
    {
        $subject = "[Newsletter] New subscriber: {$subscriber->email}";

        $viewData = [
            'badgeText' => 'Newsletter Subscriber',
            'badgeBg' => '#0d9488', // Teal
            'heading' => 'New Newsletter Subscription',
            'subheading' => 'A user has subscribed to the Vedic Remedy newsletter list.',
            'details' => [
                'Subscriber Email' => $subscriber->email,
                'Subscribed Time' => now()->format('M d, Y h:i A T'),
            ],
            'actionText' => 'View Newsletter Subscribers',
            'actionUrl' => route('admin.newsletter.list'),
        ];

        return self::send($subject, $viewData, $subscriber->email);
    }

    /**
     * 7. Notify admin of Refund / Withdrawal Requests.
     */
    public static function notifyRefundRequest(RefundRequest $refundRequest): bool
    {
        $booking = $refundRequest->booking;
        $user = $refundRequest->user;
        $amount = floatval($refundRequest->amount ?? ($booking->price ?? 0));
        $customerName = $user ? $user->name : 'Customer';
        $customerEmail = $user ? $user->email : 'N/A';

        $subject = "[Refund Request] Booking #{$refundRequest->booking_id} ($" . number_format($amount, 2) . ") by {$customerName}";

        $viewData = [
            'badgeText' => 'Refund Request',
            'badgeBg' => '#dc2626', // Red
            'heading' => 'New Refund / Withdrawal Request Submitted',
            'subheading' => 'A customer has submitted a request for refund on their booking.',
            'details' => [
                'Booking ID' => '#' . $refundRequest->booking_id,
                'Customer Name' => $customerName,
                'Customer Email' => $customerEmail,
                'Service' => $booking && $booking->service ? $booking->service->name : ($booking->service_name ?? 'N/A'),
                'Requested Refund Amount' => '$' . number_format($amount, 2) . ' USD',
                'Reason for Refund' => $refundRequest->reason ?? 'No reason provided',
                'Status' => 'Pending Review',
                'Submitted Time' => now()->format('M d, Y h:i A T'),
            ],
            'actionText' => 'Review Refund Request in Admin',
            'actionUrl' => route('admin.refund-requests.list'),
        ];

        return self::send($subject, $viewData, $customerEmail, $customerName);
    }

    /**
     * 8. Notify admin of new Reviews submitted.
     */
    public static function notifyReviewSubmitted(Review $review): bool
    {
        $subject = "[New Review] {$review->name} rated {$review->rating}/5 stars";

        $viewData = [
            'badgeText' => 'Customer Review',
            'badgeBg' => '#eab308', // Yellow
            'heading' => 'New Customer Review Submitted',
            'subheading' => 'A customer has submitted a review which is pending admin approval.',
            'details' => [
                'Reviewer Name' => $review->name,
                'Reviewer Email' => $review->email,
                'Star Rating' => str_repeat('⭐', $review->rating) . " ({$review->rating}/5)",
                'Review Comment' => $review->comment,
                'Status' => 'Pending Approval',
                'Submitted Time' => now()->format('M d, Y h:i A T'),
            ],
            'actionText' => 'View Public Reviews',
            'actionUrl' => route('reviews'),
        ];

        return self::send($subject, $viewData, $review->email, $review->name);
    }
}
