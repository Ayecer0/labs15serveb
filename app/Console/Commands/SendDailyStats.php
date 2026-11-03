<?php

namespace App\Console\Commands;

use App\Mail\DailyStatsMail;
use App\Models\Article;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class SendDailyStats extends Command
{
    protected $signature = 'stats:send';

    protected $description = 'Отправляет модераторам статистику сайта за день';

    public function handle(): int
    {
        $views = ArticleView::whereDate('created_at', today())
            ->select('url', DB::raw('count(*) as total'))
            ->groupBy('url')
            ->orderByDesc('total')
            ->get()
            ->map(function ($row) {
                $article = Article::find((int) basename($row->url));

                return [
                    'title' => $article?->title ?? $row->url,
                    'url' => $row->url,
                    'count' => (int) $row->total,
                ];
            })
            ->all();

        $totalViews = array_sum(array_column($views, 'count'));
        $commentsCount = Comment::whereDate('created_at', today())->count();

        $emails = User::whereHas('role', fn ($query) => $query->where('name', 'moderator'))
            ->pluck('email');

        $sent = 0;

        foreach ($emails as $email) {
            try {
                Mail::to($email)->send(new DailyStatsMail($views, $totalViews, $commentsCount));
                $sent++;
            } catch (\Throwable $e) {
                report($e);
                $this->error("Не удалось отправить на {$email}");
            }
        }

        $this->info("Отправлено писем: {$sent}");

        return self::SUCCESS;
    }
}