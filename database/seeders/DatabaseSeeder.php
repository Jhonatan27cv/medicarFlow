<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('roles')->insert([
            ['role_id' => 1, 'role_name' => 'Administrador'],
            ['role_id' => 2, 'role_name' => 'Operativo'],
        ]);

        DB::table('users')->insert([
            [
                'full_name' => 'Ana Garcia',
                'username' => 'admin_ana',
                'password' => Hash::make('12345'),
                'role_id' => 1,
                'registration_date' => '2024-01-10',
            ],
            [
                'full_name' => 'Luis Perez',
                'username' => 'oper_luis',
                'password' => Hash::make('12345'),
                'role_id' => 2,
                'registration_date' => '2024-01-15',
            ],
            [
                'full_name' => 'Maria Lopez',
                'username' => 'admin_maria',
                'password' => Hash::make('12345'),
                'role_id' => 1,
                'registration_date' => '2024-02-01',
            ],
        ]);

        $this->call([
            PatientSeeder::class,
            HospitalSeeder::class,
            OtherServiceSeeder::class,
        ]);
    }
}
