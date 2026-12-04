@extends('layout')

@section('content')
    <h1>Редактирование комментария</h1>

    <form method="POST" action="{{ route('comments.update', $comment) }}">
        @csrf
        @method('PUT')
        <textarea name="text" rows="5" required>{{ old('text', $comment->text) }}</textarea>
        @error('text')<div>{{ $message }}</div>@enderror
        <button type="submit">Сохранить</button>
        <a href="{{ route('articles.show', $comment->article_id) }}">Отмена</a>
    </form>
@endsection
