<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@example.com']);

        // role is intentionally not mass assignable, so it is set explicitly.
        $admin->forceFill([
            'name' => 'Admin',
            'password' => Hash::make('Admin@123'),
            'role' => 'admin',
        ])->save();
    }
}
