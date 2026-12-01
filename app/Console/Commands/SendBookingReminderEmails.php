<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\BookingAssign;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Log;
class SendBookingReminderEmails extends Command
{
    protected $signature = 'emails:send-booking-reminders';
    protected $description = 'Send email to users 15 minutes after booking time slot';

    public function handle()
{
    $now = Carbon::now('America/New_York'); // EST time zone
    Log::info('step1 $now (EST) => ' . $now);

    $assigns = BookingAssign::with(['booking.user', 'booking.service'])
        ->where('email_sent', false)
        ->get();
    
    foreach ($assigns as $assign) {
        $timeSlot = $assign->booking->time_slot;

        if ($timeSlot) {
            $slotTime = Carbon::parse($timeSlot, 'UTC')->setTimezone('America/New_York');
            $sendTime = $slotTime->copy()->addMinutes(15);

            Log::info('step3 $timeSlot (UTC) => ' . $timeSlot);
            Log::info('step4 $slotTime (EST) => ' . $slotTime);
            Log::info('step4 $sendTime (EST) => ' . $sendTime);
            Log::info('step5 $now (EST) => ' . $now);
            Log::info('🕒 [CHECK] Now(EST): ' . $now . ' | SendTime(EST): ' . $sendTime);
            Log::info("✅ Email condition passed — Now: $now | SendAt: $sendTime");


            if ($now->greaterThanOrEqualTo($sendTime)) {
                Mail::send('emails.booking-assigned', ['booking' => $assign->booking], function ($message) use ($assign) {
                    $message->to($assign->booking->user->email);
                    $message->subject('Your Vedic Booking Reminder');
                });

                Log::info('email sent to => ' . $assign->booking->user->email);

                $assign->email_sent = true;
                $assign->save();

                $this->info("Email sent to: " . $assign->booking->user->email);
            }
        }
    }

    return 0;
}

}
