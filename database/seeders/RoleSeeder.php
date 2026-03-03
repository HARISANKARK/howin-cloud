<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'id' => 1,
                'name' => 'editor',
                'guard_name' => 'web',
                'created_at' => '2025-06-17 11:18:47',
                'updated_at' => '2025-06-17 11:18:47',
            ],
            [
                'id' => 2,
                'name' => 'super-admin',
                'guard_name' => 'web',
                'created_at' => '2025-06-17 11:18:54',
                'updated_at' => '2025-06-17 11:18:54',
            ],
            [
                'id' => 3,
                'name' => 'worker',
                'guard_name' => 'web',
                'created_at' => '2025-06-17 11:18:54',
                'updated_at' => '2025-06-17 11:18:54',
            ],
        ];

        DB::table('roles')->insert($roles);
    }
}
