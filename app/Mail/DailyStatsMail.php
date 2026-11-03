<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DailyStatsMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public array $views,
        public int $totalViews,
        public int $commentsCount,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Статистика сайта за ' . now()->format('d.m.Y'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.daily-stats',
        );
    }
}