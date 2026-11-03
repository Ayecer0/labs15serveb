<?php

namespace App\Http\Controllers;

use App\Events\NewArticleEvent;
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
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Article::class);

        $page = (int) $request->query('page', 1);

        $articles = Cache::remember('articles_page_' . $page, now()->addMinutes(10), function () {
            return Article::latest()->paginate(5);
        });

        return view('articles.index', ['articles' => $articles]);
    }

    public function create()
    {
        Gate::authorize('create', Article::class);

        return view('articles.create');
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

        return redirect()->route('articles.index');
    }

    public function show(Request $request, Article $article)
    {
        Gate::authorize('view', $article);

        if ($request->user() && $request->filled('notify')) {
            $request->user()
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

        return view('articles.show', $data);
    }

    public function edit(Article $article)
    {
        Gate::authorize('update', $article);

        return view('articles.edit', ['article' => $article]);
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

        return redirect()->route('articles.show', $article->id);
    }

    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);

        $article->delete();

        Cache::flush();

        return redirect()->route('articles.index');
    }
}