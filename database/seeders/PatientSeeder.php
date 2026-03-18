<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('patients')->insert([
            [
                'name' => 'Juanito Alimaña',
                'age' => 5,
                'gender' => 'M',
                'eps' => 'Sura',
                'admission_date' => '2024-03-01',
            ],
            [
                'name' => 'Pepa Pig',
                'age' => 25,
                'gender' => 'F',
                'eps' => 'Coomeva',
                'admission_date' => '2024-03-02',
            ],
            [
                'name' => 'Pedro Picapiedra',
                'age' => 45,
                'gender' => 'M',
                'eps' => 'Sura',
                'admission_date' => '2024-03-02',
            ],
        ]);

        DB::table('medical_records')->insert([
            [
                'disease' => 'Gripa Aviar',
                'allergies' => 'Polvo',
                'patient_id' => 1,
            ],
            [
                'disease' => 'Gastritis',
                'allergies' => 'Ninguna',
                'patient_id' => 2,
            ],
        ]);
    }
}
