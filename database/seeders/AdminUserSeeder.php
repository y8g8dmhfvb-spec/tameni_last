<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * إنشاء حسابات Admin
     * يجب تعيين ADMIN_SUPER_EMAIL و ADMIN_SUPER_PHONE وكلمات المرور في .env.
     */
    public function run(): void
    {
        $superAdminConfig = config('admin.seeding.super_admin', []);
        $superPassword = $superAdminConfig['password'] ?? null;
        $superEmail = $superAdminConfig['email'] ?? null;
        $superPhone = $superAdminConfig['phone'] ?? null;
        $managerPassword = config('admin.seeding.manager_password');
        $viewerPassword = config('admin.seeding.viewer_password');

        if (
            ! is_string($superPassword) || trim($superPassword) === ''
            || ! is_string($managerPassword) || trim($managerPassword) === ''
            || ! is_string($viewerPassword) || trim($viewerPassword) === ''
        ) {
            throw new RuntimeException(
                'Set ADMIN_SUPER_PASSWORD, ADMIN_MANAGER_PASSWORD, and ADMIN_VIEWER_PASSWORD before seeding admin accounts.'
            );
        }

        if (! is_string($superEmail) || filter_var($superEmail, FILTER_VALIDATE_EMAIL) === false) {
            throw new RuntimeException('Set ADMIN_SUPER_EMAIL to a valid email address.');
        }

        // Super Admin Account
        $superAdmin = Admin::firstOrNew(['email' => $superEmail]);
        if (is_string($superPhone) && trim($superPhone) !== '') {
            $superAdmin->phone = trim($superPhone);
        } elseif (! $superAdmin->exists || trim((string) $superAdmin->phone) === '') {
            throw new RuntimeException('Set ADMIN_SUPER_PHONE before creating the super admin.');
        }

        $superAdmin->fill([
            'name' => 'Super Admin',
            'email' => $superEmail,
            'password' => Hash::make($superPassword),
            'status' => 1,
            'type' => 1,
        ])->save();

        // Regular Admin Account
        User::updateOrCreate(
            ['email' => 'manager@tamin.sa'],
            [
                'name' => 'Admin Manager',
                'password' => Hash::make($managerPassword),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Viewer Account (Read-only)
        User::updateOrCreate(
            ['email' => 'viewer@tamin.sa'],
            [
                'name' => 'Dashboard Viewer',
                'password' => Hash::make($viewerPassword),
                'role' => 'viewer',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('✅ Admin users created/updated successfully!');
        $this->command->table(
            ['Email', 'Guard', 'Role'],
            [
                [$superEmail, 'super_admin', 'Super Admin'],
                ['manager@tamin.sa', 'web', 'Admin Manager'],
                ['viewer@tamin.sa', 'web', 'Dashboard Viewer'],
            ]
        );
        $this->command->warn('⚠️  Set ADMIN_SUPER_EMAIL, ADMIN_SUPER_PHONE, and all admin passwords in .env.');
    }
}
