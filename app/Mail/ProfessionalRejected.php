<?php

namespace App\Mail;

use App\Models\ProfessionalAccount;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProfessionalRejected extends Mailable
{
    use Queueable, SerializesModels;

    public $professional;
    public $reason;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(ProfessionalAccount $professional, $reason = null)
    {
        $this->professional = $professional;
        $this->reason = $reason;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Professional Account Application Update - ' . config('app.name'))
                    ->view('emails.professional.rejected');
    }
}
