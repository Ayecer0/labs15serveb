<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

// --- Защищённые маршруты: только для авторизованных (токен Sanctum) ---
// Должны быть объявлены раньше публичных, чтобы /articles/create
// не перехватывался маршрутом /articles/{article}
Route::middleware('auth:sanctum')->group(function () {
    Route::resource('articles', ArticleController::class)->except(['index', 'show']);

    // Выход
    Route::post('/auth/logout', [AuthController::class, 'logout'])->name('logout');
});

// --- Публичные маршруты ---
Route::resource('articles', ArticleController::class)->only(['index', 'show']);

Route::get('/', [MainController::class, 'index']);
Route::get('/galery/{full_image}', [MainController::class, 'show']);

// Регистрация и вход - только для гостей (авторизованных перенаправит на главную)
Route::middleware('guest')->group(function () {
    Route::get('/signup', [AuthController::class, 'create']);
    Route::post('/signup', [AuthController::class, 'signup']);

    Route::get('/auth/login', [AuthController::class, 'login'])->name('login');
    Route::post('/auth/login', [AuthController::class, 'signin']);
});

Route::get('/about', function () {
    return view('main.about');
});

Route::get('/contact', function () {
    $contact = [
        'name' => 'Polytech',
        'adres' => 'B.Semenovskay',
        'phone' => '8(495) 423-2323',
        'email' => '@mospolytech.ru',
        'student' => 'Goncharyuk Vadim',
        'group' => '251-3210',
    ];

    return view('main.contact', ['contact' => $contact]);
});