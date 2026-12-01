<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class InitialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $email = config('admin.seeding.super_admin.email');
        $password = config('admin.seeding.super_admin.password');
        $phone = config('admin.seeding.super_admin.phone');

        if (! is_string($password) || trim($password) === '') {
            throw new RuntimeException('Set ADMIN_SUPER_PASSWORD before seeding the super admin.');
        }

        if (! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new RuntimeException('Set ADMIN_SUPER_EMAIL to a valid email address.');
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
            'type' => 1,
            'status' => 1,
            'password' => Hash::make($password),
        ])->save();
    }
}
