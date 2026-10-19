<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ArticleController extends Controller
{
    /**
     * Список статей (доступен всем).
     */
    public function index()
    {
        Gate::authorize('viewAny', Article::class);

        $articles = Article::latest()->paginate(5);
        return view('articles.index', ['articles' => $articles]);
    }

    /**
     * Форма создания статьи (только модератор).
     */
    public function create()
    {
        Gate::authorize('create', Article::class);

        return view('articles.create');
    }

    /**
     * Сохранение новой статьи (только модератор).
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Article::class);

        $request->validate([
            'title' => 'required|max:255',
            'shortDesc' => 'required',
            'desc' => 'required',
        ]);

        Article::create([
            'datePublic' => $request->datePublic,
            'title' => $request->title,
            'shortDesc' => $request->shortDesc,
            'desc' => $request->desc,
        ]);

        return redirect()->route('articles.index');
    }

    /**
     * Просмотр статьи (доступен всем).
     */
    public function show(Article $article)
    {
        Gate::authorize('view', $article);

        return view('articles.show', ['article' => $article]);
    }

    /**
     * Форма редактирования статьи (только модератор).
     */
    public function edit(Article $article)
    {
        Gate::authorize('update', $article);

        return view('articles.edit', ['article' => $article]);
    }

    /**
     * Сохранение изменений статьи (только модератор).
     */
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

        // Переход на страницу изменённой статьи
        return redirect()->route('articles.show', $article->id);
    }

    /**
     * Удаление статьи (только модератор).
     */
    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);

        $article->delete();
        return redirect()->route('articles.index');
    }
}