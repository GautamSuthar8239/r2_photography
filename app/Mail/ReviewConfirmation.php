<?php

namespace App\Mail;

use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReviewConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Review $review,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Thank You for Your Review — R2 Photography',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.review-confirmation',
        );
    }
}
