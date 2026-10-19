<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Заполняем таблицу ролей.
     */
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'moderator'], ['title' => 'Модератор']);
        Role::firstOrCreate(['name' => 'reader'], ['title' => 'Читатель']);
    }
}
