<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AuthMailCustomer extends Mailable
{
    use Queueable, SerializesModels;

    public $details;

    public function __construct($details)
    {
        $this->details = $details; // ✅ betulkan bagian ini
    }

    public function build()
    {
        return $this->subject('Verifikasi Akun EuyStore')
                    ->view('mail.verify')
                    ->with('details', $this->details); // ✅ kirim data ke view
    }
}
