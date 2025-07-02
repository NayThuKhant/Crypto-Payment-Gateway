<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class UserSeeder extends Seeder
{
    public const array SUPER_ADMIN_USER = [
        'name' => 'Super Admin',
        'email' => 'superadmin@crypto-payment-gateway.test',
        'password' => 'password',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! User::where('email', self::SUPER_ADMIN_USER['email'])->exists()) {
            Artisan::call('make:filament-user', [
                '--name' => self::SUPER_ADMIN_USER['name'],
                '--email' => self::SUPER_ADMIN_USER['email'],
                '--password' => self::SUPER_ADMIN_USER['password'],
            ]);
        }
    }
}
