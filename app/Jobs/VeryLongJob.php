<?php

namespace App\Jobs;

use App\Mail\NewArticleMail;
use App\Models\Article;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class VeryLongJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Article $article)
    {
        $this->onConnection('database');
    }

    public function handle(): void
    {
        $emails = User::whereHas('role', fn ($query) => $query->where('name', 'moderator'))
            ->pluck('email');

        foreach ($emails as $email) {
            try {
                Mail::to($email)->send(new NewArticleMail($this->article));
            } catch (\Throwable $e) {
                report($e);
            }
        }
    }
}