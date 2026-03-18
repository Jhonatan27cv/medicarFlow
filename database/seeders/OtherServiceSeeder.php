<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OtherServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('laboratories')->insert([
            [
                'exam_type' => 'Sangre',
                'result' => 'Normal',
                'date' => '2024-03-05'
            ],
            [
                'exam_type' => 'Orina',
                'result' => 'Alterado',
                'date' => '2024-03-06'
            ],
        ]);

        DB::table('billings')->insert([
            [
                'payment_method' => 'Efectivo',
                'amount' => 50000.00,
                'date' => '2024-03-01'
            ],
            [
                'payment_method' => 'Tarjeta',
                'amount' => 120000.00,
                'date' => '2024-03-02'
            ],
        ]);

        DB::table('pqr_complaints')->insert([
            [
                'type' => 'Queja',
                'status' => 'Pendiente',
                'patient_id' => 1,
                'date' => '2024-03-05'
            ],
            [
                'type' => 'Sugerencia',
                'status' => 'Resuelto',
                'patient_id' => 2,
                'date' => '2024-03-06'
            ],
        ]);

        DB::table('suppliers')->insert([
            [
                'supplier_name' => 'Meditech SA',
                'debt_amount' => 5000000.00,
                'calification' => 5
            ],
            [
                'supplier_name' => 'Farmasur',
                'debt_amount' => 200000.00,
                'calification' => 3
            ],
        ]);

        DB::table('toilet_supplies')->insert([
            [
                'article' => 'Jabon Quirurgico',
                'quantity' => 20,
                'usage_area' => 'Urgencias'
            ],
            [
                'article' => 'Cloro',
                'quantity' => 5,
                'usage_area' => 'Pisos'
            ],
        ]);

        DB::table('paysheet_pers')->insert([
            [
                'charge' => 'Enfermera',
                'salary' => 2500000,
                'faults' => 0
            ],
            [
                'charge' => 'Secretaria',
                'salary' => 1300000,
                'faults' => 2
            ],
        ]);
    }
}
