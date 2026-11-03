@extends('layout')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Модерация комментариев</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse ($comments as $comment)
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <div>
                        <strong>{{ $comment->user->name }}</strong>
                        <span class="text-muted">
                            к статье
                            <a href="{{ route('articles.show', $comment->article_id) }}">{{ $comment->article->title }}</a>
                        </span>
                    </div>
                    <small class="text-muted">{{ $comment->created_at->format('d.m.Y H:i') }}</small>
                </div>

                <p class="mb-3">{{ $comment->text }}</p>

                <div class="d-flex gap-2">
                    <form action="{{ route('comments.approve', $comment->id) }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">Принять</button>
                    </form>

                    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">Отклонить</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Нет комментариев, ожидающих модерации.</p>
    @endforelse
</div>
@endsection
