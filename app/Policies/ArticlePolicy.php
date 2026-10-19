<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ArticlePolicy
{
    // Просматривать список и отдельные статьи может любой (в том числе гость)
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Article $article): bool
    {
        return true;
    }

    // Остальные действия доступны только модератору.
    // Модератора пропускает шлюз Gate::before (AppServiceProvider),
    // поэтому сюда он не доходит; читателю возвращается отказ с сообщением.
    public function create(User $user): Response
    {
        return Response::deny('Создавать новости может только модератор.');
    }

    public function update(User $user, Article $article): Response
    {
        return Response::deny('Редактировать новости может только модератор.');
    }

    public function delete(User $user, Article $article): Response
    {
        return Response::deny('Удалять новости может только модератор.');
    }
}
