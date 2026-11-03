<?php

namespace App\Http\Controllers\API;

use App\Events\NewArticleEvent;
use App\Http\Controllers\Controller;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;

class ArticleController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Article::class);

        return response()->json(Article::latest()->paginate(5));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Article::class);

        $request->validate([
            'title' => 'required|max:255',
            'shortDesc' => 'required',
            'desc' => 'required',
        ]);

        $article = Article::create([
            'datePublic' => $request->datePublic,
            'title' => $request->title,
            'shortDesc' => $request->shortDesc,
            'desc' => $request->desc,
        ]);

        $pages = (int) ceil(Article::count() / 5) + 1;
        for ($page = 1; $page <= $pages; $page++) {
            Cache::forget('articles_page_' . $page);
        }

        $readers = User::where('id', '!=', $request->user()->id)
            ->whereDoesntHave('role', fn ($query) => $query->where('name', 'moderator'))
            ->get();

        Notification::send($readers, new NewArticleNotification($article));

        VeryLongJob::dispatch($article);
        NewArticleEvent::dispatch($article);

        return response()->json($article, 201);
    }

    public function show(Request $request, Article $article)
    {
        Gate::authorize('view', $article);

        if ($request->user('sanctum') && $request->filled('notify')) {
            $request->user('sanctum')
                ->notifications()
                ->where('id', $request->query('notify'))
                ->first()
                ?->markAsRead();
        }

        $data = Cache::rememberForever('article_' . $article->id, function () use ($article) {
            return [
                'article' => $article,
                'comments' => $article->comments()
                    ->where('is_approved', true)
                    ->with('user')
                    ->latest()
                    ->get(),
            ];
        });

        return response()->json([
            'article' => $data['article'],
            'comments' => $data['comments']->map(fn ($comment) => [
                'id' => $comment->id,
                'text' => $comment->text,
                'author' => $comment->user->name,
                'created_at' => $comment->created_at,
            ]),
        ]);
    }

    public function update(Request $request, Article $article)
    {
        Gate::authorize('update', $article);

        $request->validate([
            'title' => 'required|max:255',
            'shortDesc' => 'required',
            'desc' => 'required',
        ]);

        $article->update([
            'datePublic' => $request->datePublic,
            'title' => $request->title,
            'shortDesc' => $request->shortDesc,
            'desc' => $request->desc,
        ]);

        Cache::flush();

        return response()->json($article);
    }

    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);

        $article->delete();

        Cache::flush();

        return response()->json(['message' => 'Статья удалена.']);
    }
}