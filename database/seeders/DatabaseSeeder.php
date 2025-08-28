<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            LibraryMasterDataSeeder::class,
            SiteSettingSeeder::class,
        ]);

        // Create admin user
        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@library.sch.id',
            'role_id' => 1, // Admin role
            'status' => 'active',
        ]);

        // Create petugas user
        User::factory()->create([
            'name' => 'Petugas Perpustakaan',
            'email' => 'petugas@library.sch.id',
            'role_id' => 2, // Petugas role
            'status' => 'active',
        ]);

        // Create kepala sekolah user
        User::factory()->create([
            'name' => 'Kepala Sekolah',
            'email' => 'kepsek@library.sch.id',
            'role_id' => 3, // Kepala Sekolah role
            'status' => 'active',
        ]);
    }
}
