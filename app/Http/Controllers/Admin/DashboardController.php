<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        
        // === ADMISIONES DEL MES ACTUAL ===
        $patientsThisMonth = Patient::whereMonth('admission_date', now()->month)
            ->whereYear('admission_date', now()->year)
            ->count();
        
        // === DISTRIBUCIÓN POR GÉNERO ===
        $malePatients = Patient::where('gender', 'M')->count();
        $femalePatients = Patient::where('gender', 'F')->count();
        $otherPatients = Patient::where('gender', 'Other')->count();
        
        // === EDAD PROMEDIO ===
        $averageAge = round(Patient::avg('age'), 1);
        
        // === PACIENTES POR EPS ===
        $patientsByEps = Patient::select('eps', DB::raw('count(*) as total'))
            ->groupBy('eps')
            ->get();
        
        // === PACIENTES RECIENTES (últimos 5) ===
        $recentPatients = Patient::latest('admission_date')
            ->take(5)
            ->get();
        
        // === REGISTROS MÉDICOS RECIENTES ===
        $recentMedicalRecords = MedicalRecord::with('patient')
            ->latest('record_id')
            ->take(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'user',
            'totalPatients',
            'totalMedicalRecords',
            'patientsThisMonth',
            'malePatients',
            'femalePatients',
            'otherPatients',
            'averageAge',
            'patientsByEps',
            'recentPatients',
            'recentMedicalRecords'
        ));
    }
}
