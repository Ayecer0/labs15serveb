<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Comment::class);

        $comments = Comment::with(['article', 'user'])
            ->where('is_approved', false)
            ->latest()
            ->get();

        return view('comments.index', ['comments' => $comments]);
    }

    public function store(Request $request, Article $article)
    {
        Gate::authorize('create', Comment::class);

        $validated = $request->validate([
            'text' => 'required|string|max:1000',
        ]);

        Comment::create([
            'article_id' => $article->id,
            'user_id'    => $request->user()->id,
            'text'       => $validated['text'],
        ]);

        return redirect()->route('articles.show', $article->id)
            ->with('success', 'Комментарий отправлен и ожидает модерации.');
    }

    public function approve(Comment $comment)
    {
        Gate::authorize('update', $comment);

        $comment->is_approved = true;
        $comment->save();

        Cache::forget('article_' . $comment->article_id);

        return redirect()->route('comments.index')
            ->with('success', 'Комментарий принят.');
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('delete', $comment);

        $comment->delete();

        return redirect()->route('comments.index')
            ->with('success', 'Комментарий отклонён.');
    }
}