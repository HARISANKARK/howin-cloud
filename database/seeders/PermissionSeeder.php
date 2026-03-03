<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            [
                'id' => 1,
                'name' => 'create',
                'guard_name' => 'web',
                'created_at' => '2025-06-17 11:19:37',
                'updated_at' => '2025-06-17 11:19:37',
            ],
            [
                'id' => 2,
                'name' => 'view',
                'guard_name' => 'web',
                'created_at' => '2025-06-17 11:19:44',
                'updated_at' => '2025-06-17 11:19:44',
            ],
            [
                'id' => 3,
                'name' => 'edit',
                'guard_name' => 'web',
                'created_at' => '2025-06-17 11:19:54',
                'updated_at' => '2025-06-17 11:19:54',
            ],
            [
                'id' => 4,
                'name' => 'delete',
                'guard_name' => 'web',
                'created_at' => '2025-06-17 11:20:17',
                'updated_at' => '2025-06-17 11:20:17',
            ],
            [
                'id' => 5,
                'name' => 'dashboard',
                'guard_name' => 'web',
                'created_at' => '2025-06-17 11:22:49',
                'updated_at' => '2025-06-17 11:22:49',
            ],
            [
                'id' => 6,
                'name' => 'tasks',
                'guard_name' => 'web',
                'created_at' => '2025-06-17 11:22:59',
                'updated_at' => '2025-06-17 11:22:59',
            ],
            [
                'id' => 7,
                'name' => 'activity_logs',
                'guard_name' => 'web',
                'created_at' => '2025-06-17 11:22:59',
                'updated_at' => '2025-06-17 11:22:59',
            ]
        ];

        DB::table('permissions')->insert($permissions);
    }
}
