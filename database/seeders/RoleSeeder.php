<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Admin',
                'description' => 'Administrator dengan akses penuh ke semua fitur sistem',
                'permissions' => [
                    'dashboard.view',
                    'roles.view', 'roles.create', 'roles.edit', 'roles.delete',
                    'classes.view', 'classes.create', 'classes.edit', 'classes.delete',
                    'majors.view', 'majors.create', 'majors.edit', 'majors.delete',
                    'book-categories.view', 'book-categories.create', 'book-categories.edit', 'book-categories.delete',
                    'book-types.view', 'book-types.create', 'book-types.edit', 'book-types.delete',
                    'book-sources.view', 'book-sources.create', 'book-sources.edit', 'book-sources.delete',
                    'members.view', 'members.create', 'members.edit', 'members.delete',
                    'books.view', 'books.create', 'books.edit', 'books.delete',
                    'guests.view', 'guests.create', 'guests.edit', 'guests.delete',
                    'borrowings.view', 'borrowings.create', 'borrowings.edit', 'borrowings.delete',
                    'reports.view',
                    'settings.view', 'settings.edit',
                ]
            ],
            [
                'name' => 'Petugas',
                'description' => 'Staff perpustakaan dengan akses terbatas',
                'permissions' => [
                    'dashboard.view',
                    'members.view',
                    'books.view',
                    'guests.view', 'guests.create', 'guests.edit',
                    'borrowings.view', 'borrowings.create', 'borrowings.edit',
                ]
            ],
            [
                'name' => 'Kepala Sekolah',
                'description' => 'Kepala sekolah dengan akses laporan dan statistik',
                'permissions' => [
                    'dashboard.view',
                    'reports.view',
                ]
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}