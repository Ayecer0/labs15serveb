<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>News</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @vite(['resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">

    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="/">Навигация</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="{{ url('/about') }}">О нас</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Контакты</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('articles.index') ? 'active' : '' }}" href="{{ route('articles.index') }}">Articles</a>
                        </li>
                        @can('create', App\Models\Article::class)
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('articles.create') ? 'active' : '' }}" href="{{ route('articles.create') }}">Create article</a>
                            </li>
                        @endcan
                        @can('viewAny', App\Models\Comment::class)
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('comments.index') ? 'active' : '' }}" href="{{ route('comments.index') }}">
                                    Модерация
                                    @php($pending = App\Models\Comment::where('is_approved', false)->count())
                                    @if ($pending > 0)
                                        <span class="badge bg-danger">{{ $pending }}</span>
                                    @endif
                                </a>
                            </li>
                        @endcan
                    </ul>

                    <div class="d-flex align-items-center gap-2 ms-lg-auto mt-2 mt-lg-0">
                        @auth
                            @php($unread = auth()->user()->unreadNotifications)
                            <div class="dropdown">
                                <a class="btn btn-outline-secondary btn-sm dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-bell"></i> Уведомления
                                    @if ($unread->count() > 0)
                                        <span class="badge bg-danger">{{ $unread->count() }}</span>
                                    @endif
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    @forelse ($unread as $notification)
                                        <li>
                                            <a class="dropdown-item" href="{{ route('articles.show', ['article' => $notification->data['article_id'], 'notify' => $notification->id]) }}">
                                                {{ $notification->data['title'] }}
                                            </a>
                                        </li>
                                    @empty
                                        <li><span class="dropdown-item-text text-muted">Нет новых уведомлений</span></li>
                                    @endforelse
                                </ul>
                            </div>

                            <span class="navbar-text me-2">
                                <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                            </span>
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-box-arrow-right"></i> Выйти
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-box-arrow-in-right"></i> Войти
                            </a>
                            <a href="{{ url('/signup') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-person-plus"></i> Регистрация
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <div id="app"></div>

    <main class="flex-grow-1">
        <div class="container mt-4">
            @yield('content')
        </div>
    </main>

    <footer class="text-center py-3 mt-auto">
        <p class="text-muted mb-0">Выполнил: Гончарюк Вадим | Группа: 251-3210</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>