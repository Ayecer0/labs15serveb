<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Статистика сайта</title>
</head>
<body style="font-family: Arial, sans-serif; color: #212529; line-height: 1.5;">
    <h2>Статистика сайта за {{ now()->format('d.m.Y') }}</h2>

    <p>Всего просмотров статей: <strong>{{ $totalViews }}</strong></p>
    <p>Новых комментариев: <strong>{{ $commentsCount }}</strong></p>

    @if (count($views) > 0)
        <table cellpadding="6" cellspacing="0" border="1" style="border-collapse: collapse;">
            <tr>
                <th align="left">Статья</th>
                <th>Просмотры</th>
            </tr>
            @foreach ($views as $view)
                <tr>
                    <td><a href="{{ $view['url'] }}">{{ $view['title'] }}</a></td>
                    <td align="center">{{ $view['count'] }}</td>
                </tr>
            @endforeach
        </table>
    @else
        <p>Сегодня просмотров не было.</p>
    @endif

    <hr>
    <p style="color: #6c757d; font-size: 12px;">Это автоматическое письмо, отвечать на него не нужно.</p>
</body>
</html>