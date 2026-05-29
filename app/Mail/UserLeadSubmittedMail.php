<?php

namespace App\Mail;

use App\Models\UserLead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserLeadSubmittedMail extends Mailable
{
    use Queueable, SerializesModels;

    public UserLead $lead;

    public function __construct(UserLead $lead)
    {
        $this->lead = $lead;
    }

    public function build(): self
    {
        return $this->subject('New TutorWale lead: ' . $this->lead->name)
            ->markdown('emails.leads.submitted');
    }
}
