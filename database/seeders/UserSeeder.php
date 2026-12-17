<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@smkn3palu.sch.id'],
            [
                'name' => 'Admin Sarpras SMKN 3 Palu',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'operator1@smkn3palu.sch.id'],
            [
                'name' => 'Operator Gudang 1',
                'username' => 'operator1',
                'password' => Hash::make('password'),
                'role' => 'operator',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'operator2@smkn3palu.sch.id'],
            [
                'name' => 'Operator Gudang 2',
                'username' => 'operator2',
                'password' => Hash::make('password'),
                'role' => 'operator',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'kepsek@smkn3palu.sch.id'],
            [
                'name' => 'Kepala Sekolah (Pemantau)',
                'username' => 'kepsek',
                'password' => Hash::make('password'),
                'role' => 'viewer',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
