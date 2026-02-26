<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Dashboard
            'view_dashboard',

            // Struktur Organisasi
            'view_struktur',
            'create_struktur',
            'edit_struktur',
            'delete_struktur',

            // Program Kerja
            'view_program',
            'create_program',
            'edit_program',
            'delete_program',

            // Artikel
            'view_artikel',
            'create_artikel',
            'edit_artikel',
            'delete_artikel',
            'publish_artikel',

            // Galeri
            'view_galeri',
            'create_galeri',
            'edit_galeri',
            'delete_galeri',

            // Event
            'view_event',
            'create_event',
            'edit_event',
            'delete_event',

            // Anggota
            'view_anggota',
            'verify_anggota',
            'delete_anggota',
            'export_anggota',

            // Keuangan
            'view_keuangan',
            'create_keuangan',
            'edit_keuangan',
            'delete_keuangan',
            'export_keuangan',

            // Messages
            'view_messages',
            'reply_messages',
            'delete_messages',

            // Settings
            'view_settings',
            'edit_settings',
            'backup_database',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles
        $superAdminRole = Role::create(['name' => 'Super Admin']);
        $pengurusRole = Role::create(['name' => 'Pengurus']);
        $bendaharaRole = Role::create(['name' => 'Bendahara']);
        $editorRole = Role::create(['name' => 'Editor']);

        // Assign permissions to Super Admin (all permissions)
        $superAdminRole->givePermissionTo($permissions);

        // Assign permissions to Pengurus
        $pengurusRole->givePermissionTo([
            'view_dashboard',
            'view_struktur',
            'view_program',
            'view_artikel',
            'view_galeri',
            'view_event',
            'view_anggota',
            'view_keuangan',
            'view_messages',
            'reply_messages',
        ]);

        // Assign permissions to Bendahara
        $bendaharaRole->givePermissionTo([
            'view_dashboard',
            'view_keuangan',
            'create_keuangan',
            'edit_keuangan',
            'export_keuangan',
        ]);

        // Assign permissions to Editor
        $editorRole->givePermissionTo([
            'view_dashboard',
            'view_artikel',
            'create_artikel',
            'edit_artikel',
            'view_galeri',
            'create_galeri',
            'edit_galeri',
            'view_event',
            'create_event',
            'edit_event',
        ]);

        // Create users
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'admin@oreta.com',
                'password' => Hash::make('password'),
                'role' => 'Super Admin'
            ],
            [
                'name' => 'Pengurus ORETA',
                'email' => 'pengurus@oreta.com',
                'password' => Hash::make('password'),
                'role' => 'Pengurus'
            ],
            [
                'name' => 'Bendahara ORETA',
                'email' => 'bendahara@oreta.com',
                'password' => Hash::make('password'),
                'role' => 'Bendahara'
            ],
            [
                'name' => 'Editor ORETA',
                'email' => 'editor@oreta.com',
                'password' => Hash::make('password'),
                'role' => 'Editor'
            ],
        ];

        foreach ($users as $userData) {
            $user = User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => $userData['password'],
                'email_verified_at' => now(),
            ]);

            $user->assignRole($userData['role']);
        }

        $this->command->info('Users and roles created successfully!');
    }
}
