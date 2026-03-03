<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'id' => 1,
                'name' => 'Editor',
                'email' => 'editor@gmail.com',
                'email_verified_at' => null,
                'password' => Hash::make('12345678'), // Default password
                'remember_token' => null,
                'created_at' => '2025-06-17 11:04:20',
                'updated_at' => '2025-06-17 11:04:20',
            ],
            [
                'id' => 2,
                'name' => 'Super Admin',
                'email' => 'superadmin@gmail.com',
                'email_verified_at' => null,
                'password' => Hash::make('12345678'), // Default password
                'remember_token' => null,
                'created_at' => '2025-06-17 13:15:44',
                'updated_at' => '2025-06-17 13:15:44',
            ],
        ];

        DB::table('users')->insert($users);
    }
}
