<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Новая статья</title>
</head>
<body style="font-family: Arial, sans-serif; color: #212529; line-height: 1.5;">
    <h2 style="margin-bottom: 4px;">Добавлена новая статья</h2>
    <p style="color: #6c757d; margin-top: 0;">
        Дата публикации: {{ $article->datePublic }}
    </p>

    <h3 style="margin-bottom: 4px;">{{ $article->title }}</h3>
    <p><strong>{{ $article->shortDesc }}</strong></p>
    <p>{{ $article->desc }}</p>

    <p>
        <a href="{{ route('articles.show', $article->id) }}"
           style="display: inline-block; padding: 8px 16px; background: #0d6efd; color: #ffffff; text-decoration: none; border-radius: 4px;">
            Открыть статью
        </a>
    </p>

    <hr>
    <p style="color: #6c757d; font-size: 12px;">
        Это автоматическое письмо, отвечать на него не нужно.
    </p>
</body>
</html>
