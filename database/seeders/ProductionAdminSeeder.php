<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Seeder admin produksi.
 *
 * Jalankan sekali setelah migrasi database Supabase:
 * ADMIN_NAME="..." ADMIN_EMAIL="..." ADMIN_PASSWORD="..." \
 *   php artisan db:seed --class=ProductionAdminSeeder --force
 *
 * Jangan gunakan DatabaseSeeder (berisi akun demo & password lemah) di produksi.
 */
class ProductionAdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = trim((string) env('ADMIN_NAME', 'Administrator'));
        $email = trim((string) env('ADMIN_EMAIL'));
        $password = (string) env('ADMIN_PASSWORD');

        if ($email === '' || strlen($password) < 12) {
            throw new RuntimeException(
                'Set ADMIN_EMAIL dan ADMIN_PASSWORD (minimal 12 karakter) sebelum menjalankan ProductionAdminSeeder.'
            );
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
                'role' => UserRole::Admin->value,
                'is_active' => true,
            ],
        );
    }
}
