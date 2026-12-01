<?php

namespace App\Mail;

use App\Models\ProfessionalAccount;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProfessionalApproved extends Mailable
{
    use Queueable, SerializesModels;

    public $professional;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(ProfessionalAccount $professional)
    {
        $this->professional = $professional;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Professional Account Approved - ' . config('app.name'))
                    ->view('emails.professional.approved');
    }
}
