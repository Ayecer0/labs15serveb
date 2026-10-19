<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Сначала роли, потом пользователи (им нужны role_id)
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
        ]);

        Article::factory(10)->create();
    }
}