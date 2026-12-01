<?php


namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Booking;
use App\Models\ProfessionalAccount;

class BookingAssignedToProfessionalMail extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $professional;

    public function __construct(Booking $booking, ProfessionalAccount $professional)
    {
        $this->booking = $booking;
        $this->professional = $professional;
    }

    public function build()
    {
        return $this->subject('New Booking Assigned to You')
                    ->view('emails.booking-assigned-professional');
    }
}
