<?php

namespace App\Http\Controllers\Operative;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\MedicalRecord;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // === DATOS BÁSICOS ===
        $totalPatients = Patient::count();
        $totalMedicalRecords = MedicalRecord::count();
        
        // === ADMISIONES DEL MES ===
        $patientsThisMonth = Patient::whereMonth('admission_date', now()->month)
            ->whereYear('admission_date', now()->year)
            ->count();
        
        // === DISTRIBUCIÓN POR GÉNERO (solo M y F) ===
        $malePatients = Patient::where('gender', 'M')->count();
        $femalePatients = Patient::where('gender', 'F')->count();
        
        // === EDAD PROMEDIO ===
        $averageAge = round(Patient::avg('age'), 1);
        
        // === PACIENTES RECIENTES (últimos 5) ===
        $recentPatients = Patient::latest('admission_date')
            ->take(5)
            ->get();
        
        return view('operativo.dashboard', compact(
            'user',
            'totalPatients',
            'totalMedicalRecords',
            'patientsThisMonth',
            'malePatients',
            'femalePatients',
            'averageAge',
            'recentPatients'
        ));
    }
}
