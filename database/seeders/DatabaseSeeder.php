<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =====================================
        // 1. AKUN ADMIN
        // =====================================
        DB::table('users')->updateOrInsert(
            ['login_id' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@hotaru.local',
                'email_verified_at' => now(),
                'password' => Hash::make('admin'),
                'role' => 'admin',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        // =====================================
        // 2. AKUN PETUGAS DEMO
        // =====================================
        DB::table('users')->updateOrInsert(
            ['login_id' => 'staff01'],
            [
                'name' => 'Petugas IT',
                'email' => 'staff01@hotaru.local',
                'email_verified_at' => now(),
                'password' => Hash::make('staff123'),
                'role' => 'staff',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        // =====================================
        // 3. KATEGORI KELUHAN
        // =====================================
        $categories = [
            [
                'name' => 'Hardware',
                'description' => 'Permasalahan perangkat keras komputer dan perangkat pendukung.',
                'is_active' => true,
            ],
            [
                'name' => 'Software',
                'description' => 'Permasalahan aplikasi, sistem operasi, dan perangkat lunak.',
                'is_active' => true,
            ],
            [
                'name' => 'Network',
                'description' => 'Permasalahan jaringan internet dan konektivitas.',
                'is_active' => true,
            ],
            [
                'name' => 'Account',
                'description' => 'Permasalahan akun pengguna dan akses sistem.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['name' => $category['name']],
                array_merge($category, [
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }

        // =====================================
        // 4. PRIORITAS TIKET
        // =====================================
        $priorities = [
            ['name' => 'Low', 'description' => 'Permasalahan dengan tingkat urgensi rendah.', 'level' => 1],
            ['name' => 'Medium', 'description' => 'Permasalahan dengan tingkat urgensi sedang.', 'level' => 2],
            ['name' => 'High', 'description' => 'Permasalahan yang membutuhkan penanganan segera.', 'level' => 3],
            ['name' => 'Urgent', 'description' => 'Permasalahan kritis yang membutuhkan penanganan prioritas.', 'level' => 4],
        ];

        foreach ($priorities as $priority) {
            DB::table('priorities')->updateOrInsert(
                ['name' => $priority['name']],
                array_merge($priority, [
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}