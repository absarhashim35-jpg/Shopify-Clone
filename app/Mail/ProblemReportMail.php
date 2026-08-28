<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProblemReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        $mail = $this->subject('New Problem Report - ' . $this->data['problem_type'])
            ->view('emails.problem-report');

        if (!empty($this->data['screenshot_path'])) {
            $mail->attach(storage_path('app/public/' . $this->data['screenshot_path']));
        }

        return $mail;
    }
}