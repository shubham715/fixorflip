<?php


namespace App\Mail;

use App\Models\RequestQuote;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RequestQuoteMail extends Mailable
{
    use Queueable, SerializesModels;

    public $quote;

    public function __construct(RequestQuote $quote)
    {
        $this->quote = $quote;
    }

    public function build()
    {
        return $this->subject('New Quote Request from Website')
                    ->view('emails.request-quote');
    }
}

