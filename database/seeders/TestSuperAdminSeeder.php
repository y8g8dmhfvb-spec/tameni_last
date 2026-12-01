<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class TestSuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdminConfig = config('admin.seeding.super_admin', []);
        $email = $superAdminConfig['email'] ?? null;
        $phone = $superAdminConfig['phone'] ?? null;
        $password = $superAdminConfig['password'] ?? null;

        if (! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new RuntimeException('Set ADMIN_SUPER_EMAIL to a valid email address.');
        }

        if (! is_string($password) || trim($password) === '') {
            throw new RuntimeException('Set ADMIN_SUPER_PASSWORD before seeding the super admin.');
        }

        $admin = Admin::firstOrNew(['email' => $email]);
        if (is_string($phone) && trim($phone) !== '') {
            $admin->phone = trim($phone);
        } elseif (! $admin->exists || trim((string) $admin->phone) === '') {
            throw new RuntimeException('Set ADMIN_SUPER_PHONE before creating the super admin.');
        }

        $admin->fill([
            'name' => 'Super Admin',
            'email' => $email,
            'password' => Hash::make($password),
            'status' => 1,
            'type' => 1,
        ])->save();

        $this->command->info('Super admin created or updated successfully.');
        $this->command->info('Email: ' . $email);
    }
}
