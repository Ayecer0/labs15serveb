<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CommentPolicy
{
    // Список комментариев на модерации - только модератор
    // (модератора пропускает Gate::before в AppServiceProvider)
    public function viewAny(User $user): Response
    {
        return Response::deny('Модерировать комментарии может только модератор.');
    }

    // Оставлять комментарии может любой авторизованный пользователь
    public function create(User $user): bool
    {
        return true;
    }

    // Принять комментарий
    public function update(User $user, Comment $comment): Response
    {
        return Response::deny('Принимать комментарии может только модератор.');
    }

    // Отклонить (удалить) комментарий
    public function delete(User $user, Comment $comment): Response
    {
        return Response::deny('Отклонять комментарии может только модератор.');
    }
}
