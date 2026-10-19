<?php

namespace App\Mail;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewArticleMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * В конструктор передаём статью.
     * Публичное свойство автоматически доступно в Blade-шаблоне письма.
     */
    public function __construct(public Article $article)
    {
    }

    /**
     * Тема письма (отправитель берётся из MAIL_FROM_ADDRESS / MAIL_FROM_NAME).
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Новая статья: ' . ($this->article->title ?? 'без названия'),
        );
    }

    /**
     * Blade-шаблон письма.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.new-article',
        );
    }
}
