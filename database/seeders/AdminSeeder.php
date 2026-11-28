<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Admin 1
        Admin::create([
            'name' => 'Admin Aldi',
            'email' => 'aldi@dishub.com',
            'password' => Hash::make('adminaldi123'),
        ]);

        // Admin 2
        Admin::create([
            'name' => 'admin Daffa',
            'email' => 'daffa@dishub.com',
            'password' => Hash::make('admindaffa123'),
        ]);
    }
}
