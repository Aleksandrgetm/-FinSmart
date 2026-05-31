<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => env('FINSMART_ADMIN_EMAIL', 'admin@finsmart.lv')],
            [
                'name' => env('FINSMART_ADMIN_NAME', 'FinSmart Admin'),
                'password' => Hash::make(env('FINSMART_ADMIN_PASSWORD', 'ChangeThisPassword123!')),
            ],
        );
    }
}
