<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (empty($email) || empty($password)) {
            throw new RuntimeException(
                'ADMIN_EMAIL dan ADMIN_PASSWORD harus diisi di file .env'
            );
        }

        // Membuat administrator jika belum tersedia
        $admin = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => config('admin.name', 'Administrator'),
                'password' => Hash::make($password),
                'is_admin' => true,
            ]
        );

        // Memastikan akun tersebut memiliki hak administrator
        $admin->forceFill([
            'name' => config('admin.name', 'Administrator'),
            'is_admin' => true,
        ])->save();

        $permissions = [
            'dashboard.view',
            // Periode
            'periods.view', 'periods.create', 'periods.update', 'periods.archive',
            // Divisi & jabatan
            'divisions.view', 'divisions.create', 'divisions.update', 'divisions.delete',
            'positions.view', 'positions.create', 'positions.update', 'positions.delete',
            // Anggota & penugasan
            'members.view', 'members.create', 'members.update', 'members.delete',
            'assignments.view', 'assignments.create', 'assignments.delete',
            // Program & kategori
            'programs.view', 'programs.create', 'programs.update', 'programs.delete', 'programs.publish',
            'program-categories.view', 'program-categories.create', 'program-categories.update', 'program-categories.delete',
            // Galeri & media
            'galleries.view', 'galleries.create', 'galleries.update', 'galleries.delete', 'galleries.upload',
            'gallery-items.view', 'gallery-items.create', 'gallery-items.delete',
            // Konten
            'posts.view', 'posts.create', 'posts.update', 'posts.delete', 'posts.publish', 'posts.archive',
            'tags.view', 'tags.create', 'tags.delete',
            // Operasional
            'messages.view', 'messages.handle', 'messages.archive',
            'profile.view', 'profile.update',
            'users.view', 'users.create', 'users.update', 'users.delete',
            'activity-logs.view',
        ];
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }
        $superAdmin = Role::findOrCreate('super-admin', 'web');
        $superAdmin->syncPermissions($permissions);
        $admin->syncRoles([$superAdmin]);

        $this->command->info(
            'Akun administrator berhasil disiapkan.'
        );
    }
}
