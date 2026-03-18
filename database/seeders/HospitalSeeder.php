<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HospitalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('medical_appointments')->insert([
            [
                'specialty' => 'Pediatria',
                'appointment_status' => 'Cumplida',
                'date' => '2024-03-10',
                'patient_id' => 1,
            ],
            [
                'specialty' => 'Odontologia',
                'appointment_status' => 'Cancelada',
                'date' => '2024-03-11',
                'patient_id' => 2,
            ],
        ]); 

        DB::table('doctors')->insert([
            [
                'doctor_name' => 'Dr. House',
                'specialty' => 'Diagnostico',
                'turn' => 'Noche',
            ],
            [
                'doctor_name' => 'Dra. Polo',
                'specialty' => 'Pediatria',
                'turn' => 'Mañana',
            ],
        ]);

        DB::table('med_receipes')->insert([
            [
                'doctor_id' => 1,
                'med_amount' => 3,
                'receipe_date' => '2024-03-08',
            ],
            [
                'doctor_id' => 2,
                'med_amount' => 1,
                'receipe_date' => '2024-03-09',
            ],
        ]);

        DB::table('emergencies')->insert([
            [
                'triage' => 1,
                'waiting_time_min' => 5,
                'date' => '2024-03-10',
            ],
            [
                'triage' => 4,
                'waiting_time_min' => 120,
                'date' => '2024-03-10',
            ],
        ]);

        DB::table('hosp_beds')->insert([
            [
                'floor' => 1,
                'bed_condition' => 'Ocupada',
            ],
            [
                'floor' => 2,
                'bed_condition' => 'Libre',
            ],
        ]);

        DB::table('ambulances')->insert([
            [
                'plate' => 'XYZ-123',
                'km_traveled' => 15000,
                'mechanic_status' => 'Bueno',
            ],
            [
                'plate' => 'ABC-789',
                'km_traveled' => 45000,
                'mechanic_status' => 'Dañado',
            ],
        ]);

        DB::table('med_equipments')->insert([
            [
                'equipment_name' => 'Resonador Magnetica',
                'usage_status' => 'En uso',
                'days_for_maintenance' => 5,
            ],
            [
                'equipment_name' => 'Monitor Signos',
                'usage_status' => 'Disponible',
                'days_for_maintenance' => 30,
            ],
        ]);
    }
}
