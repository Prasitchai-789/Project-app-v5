<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User::create([
        //     'name' => 'developer',
        //     'email' => 'developer@mail.com',
        //     'password' => Hash::make('12345678'),
        //     // 'emp_id' => '1149',
        // ]);
    }
}
