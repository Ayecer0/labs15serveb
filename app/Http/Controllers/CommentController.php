<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Comment::class);
        $comments = Comment::with(['article', 'user'])->latest()->paginate(20);
        return view('comments.index', compact('comments'));
    }

    public function store(Request $request, Article $article)
    {
        Gate::authorize('create', Comment::class);
        $data = $request->validate(['text' => ['required', 'string', 'max:2000']]);
        $article->comments()->create(['user_id' => $request->user()->id, 'text' => $data['text'], 'is_approved' => false]);
        return redirect()->route('articles.show', $article)->with('success', 'Комментарий отправлен на модерацию.');
    }

    public function edit(Comment $comment)
    {
        Gate::authorize('update', $comment);
        return view('comments.edit', compact('comment'));
    }

    public function update(Request $request, Comment $comment)
    {
        Gate::authorize('update', $comment);
        $data = $request->validate(['text' => ['required', 'string', 'max:2000']]);
        $comment->update(['text' => $data['text'], 'is_approved' => false]);
        return redirect()->route('articles.show', $comment->article_id)->with('success', 'Комментарий изменён и отправлен на модерацию.');
    }

    public function approve(Comment $comment)
    {
        Gate::authorize('approve', $comment);
        $comment->update(['is_approved' => true]);
        cache()->forget("article_" . $comment->article_id);
        return back()->with('success', 'Комментарий одобрен.');
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('delete', $comment);
        $articleId = $comment->article_id;
        $comment->delete();
        return redirect()->route('articles.show', $articleId)->with('success', 'Комментарий удалён.');
    }
}
