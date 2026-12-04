@extends('layout')

@section('content')
<div class="container mt-4">
    <div class="card" style="width: 38rem;">
        <div class="card-body">
            <h3 class="card-title mb-3">{{ $article->title }}</h3>
            <h6 class="card-subtitle mb-2 text-muted">{{ $article->shortDesc }}</h6>
            <p class="card-text mt-3">{{ $article->desc }}</p>

            {{-- Кнопки Edit / Delete видит только тот, кому разрешено (модератор) --}}
            @canany(['update', 'delete'], $article)
            <div class="mt-3 d-flex align-items-center gap-2">
                @can('update', $article)
                    <a href="{{ route('articles.edit', $article->id) }}" class="card-link">Edit</a>
                @endcan

                @can('delete', $article)
                    <form action="{{ route('articles.destroy', $article->id) }}" method="POST" class="d-inline m-0">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-link" type="submit">Delete</button>
                    </form>
                @endcan
            </div>
            @endcanany
        </div>
    </div>

    {{-- Комментарии --}}
    <div class="mt-4" style="max-width: 38rem;">
        <h4>Комментарии ({{ $comments->count() }})</h4>

        {{-- Сообщение о том, что комментарий ожидает модерации --}}
        @if (session('success'))
            <div class="alert alert-info">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @auth
            <form action="{{ route('comments.store', $article->id) }}" method="POST" class="mb-4">
                @csrf
                <div class="mb-2">
                    <label for="text" class="form-label">Ваш комментарий</label>
                    <textarea name="text" id="text" rows="3" class="form-control" required>{{ old('text') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Отправить</button>
            </form>
        @else
            <p class="text-muted">
                <a href="{{ route('login') }}">Войдите</a>, чтобы оставить комментарий.
            </p>
        @endauth

        {{-- Только комментарии, прошедшие модерацию --}}
        @forelse ($comments as $comment)
            <div class="card mb-2">
                <div class="card-body py-2">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $comment->user->name }}</strong>
                        <small class="text-muted">{{ $comment->created_at->format('d.m.Y H:i') }}</small>
                    </div>
                    <p class="mb-0 mt-1">{{ $comment->text }}</p>
                </div>
            </div>
                                @can('update', $comment)
                        <a href="{{ route('comments.edit', $comment) }}">Редактировать</a>
                    @endcan
                    @can('delete', $comment)
                        <form method="POST" action="{{ route('comments.destroy', $comment) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit">Удалить</button>
                        </form>
                    @endcan
        @empty
            <p class="text-muted">Пока нет комментариев.</p>
        @endforelse
    </div>
</div>
@endsection