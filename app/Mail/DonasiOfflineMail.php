<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DonasiOfflineMail extends Mailable
{
    public $donasi;

    public function __construct($donasi)
    {
        $this->donasi = $donasi;
    }

    public function build()
    {
        return $this->subject('Konfirmasi Donasi Offline')
            ->view('emails.donasi_offline');
    }
}
