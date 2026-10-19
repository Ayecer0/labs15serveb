<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Сохраняем в таблицу пользователей модератора (и тестового читателя).
     */
    public function run(): void
    {
        $moderatorRole = Role::where('name', 'moderator')->first();
        $readerRole = Role::where('name', 'reader')->first();

        // Пароль хешируется автоматически (cast 'hashed' в модели User)
        User::firstOrCreate(
            ['email' => 'moderator@example.com'],
            [
                'name' => 'Moderator',
                'password' => 'password',
                'role_id' => $moderatorRole?->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
                'role_id' => $readerRole?->id,
            ]
        );
    }
}
