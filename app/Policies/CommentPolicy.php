<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CommentPolicy
{
    public function viewAny(User $user): Response
    {
        return $this->isModerator($user) ? Response::allow() : Response::deny('Список комментариев доступен только модератору.');
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Comment $comment): Response
    {
        return $this->isModerator($user) || $comment->user_id === $user->id ? Response::allow() : Response::deny('Редактировать комментарий может только его автор или модератор.');
    }

    public function delete(User $user, Comment $comment): Response
    {
        return $this->isModerator($user) || $comment->user_id === $user->id ? Response::allow() : Response::deny('Удалить комментарий может только его автор или модератор.');
    }

    public function approve(User $user, Comment $comment): Response
    {
        return $this->isModerator($user) ? Response::allow() : Response::deny('Одобрять комментарии может только модератор.');
    }

    private function isModerator(User $user): bool
    {
        return $user->role?->name === 'moderator';
    }
}
