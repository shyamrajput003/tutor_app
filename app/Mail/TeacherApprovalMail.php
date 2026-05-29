<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class TeacherApprovalMail extends Mailable
{
    use Queueable, SerializesModels;

    public $teacher;
    public $loginUrl;

    public function __construct(User $teacher)
    {
        $this->teacher = $teacher;
        $this->loginUrl = route('login');
    }

    public function build()
    {
        return $this->subject('Your Teacher Account Has Been Approved')
                    ->markdown('emails.teacher.approval')
                    ->with([
                        'teacher' => $this->teacher,
                        'loginUrl' => $this->loginUrl,
                    ]);
    }
}