@extends('layout')

@section('content')
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 text-center">
                    <h1 class="display-4 text-danger">403</h1>
                    <h4 class="mb-3">Доступ запрещён</h4>
                    <p class="text-muted">
                        {{ $exception->getMessage() ?: 'У вас нет прав для выполнения этого действия.' }}
                    </p>
                    <a href="/" class="btn btn-dark mt-2">На главную</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
