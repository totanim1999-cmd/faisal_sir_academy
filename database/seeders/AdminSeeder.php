<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@faisalsiracademy.com'],
            [
                'name' => 'Faisal Sir',
                'password' => Hash::make('FsAdmin@2026'),
            ]
        );
    }
}
