<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Форма регистрации
    public function create()
    {
        return view('auth.signup');
    }

    // Сохранение нового пользователя (с валидацией данных формы)
    public function signup(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        // Новый пользователь по умолчанию получает роль "читатель"
        $readerRole = Role::where('name', 'reader')->first();

        // Пароль хешируется автоматически (cast 'hashed' в модели User)
        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => $validated['password'],
            'role_id'  => $readerRole?->id,
        ]);

        return redirect()->route('login')
            ->with('success', 'Регистрация прошла успешно. Теперь войдите в аккаунт.');
    }

    // Форма авторизации
    public function login()
    {
        return view('auth.login');
    }

    // Аутентификация + выдача токена Sanctum
    public function signin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Неверный email или пароль.'])
                ->onlyInput('email');
        }

        // Защита от фиксации сессии
        $request->session()->regenerate();

        // Присваиваем пользователю токен аутентификации
        $user = $request->user();
        $user->tokens()->delete(); // старые токены больше не нужны
        $token = $user->createToken('auth-token')->plainTextToken;

        // Сохраняем токен в сессии (его можно использовать как Bearer-токен)
        $request->session()->put('api_token', $token);

        return redirect('/');
    }

    // Выход: удаляем токен, аннулируем сессию, обновляем csrf-токен
    public function logout(Request $request)
    {
        // Удаляем токены аутентификации пользователя
        $request->user()->tokens()->delete();

        // Выходим именно из guard "web" (сессионный)
        Auth::guard('web')->logout();

        // Аннулируем сессию и обновляем CSRF-токен
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}