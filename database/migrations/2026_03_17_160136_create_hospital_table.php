<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('medical_appointments', function (Blueprint $table) {
            $table->id('appointment_id');
            $table->string('specialty', 50);
            $table->string('appointment_status', 20);
            $table->date('date');
            $table->foreignId('patient_id')->references('patient_id')->on('patients')->onDelete('cascade');
        });

        Schema::create('doctors', function (Blueprint $table) {
            $table->id('doctor_id');
            $table->string('doctor_name', 100);
            $table->string('specialty', 50);
            $table->string('turn', 20);
        });

        Schema::create('med_receipes', function (Blueprint $table) {
            $table->id('receipe_id');
            $table->foreignId('doctor_id')->references('doctor_id')->on('doctors')->onDelete('cascade');
            $table->integer('med_amount');
            $table->date('receipe_date');
        });

        Schema::create('emergencies', function (Blueprint $table) {
            $table->id('emergency_id');
            $table->integer('triage');
            $table->integer('waiting_time_min');
            $table->date('date');
        });
        
        Schema::create('hosp_beds', function (Blueprint $table) {
            $table->id('bed_id');
            $table->integer('floor');
            $table->string('bed_condition', 20);
        });

        Schema::create('ambulances', function (Blueprint $table) {
            $table->id('ambulance_id');
            $table->string('plate', 10);
            $table->integer('km_traveled');
            $table->string('mechanic_status', 20);
        });

        Schema::create('med_equipments', function (Blueprint $table) {
            $table->id('equipment_id');
            $table->string('equipment_name', 100);
            $table->string('usage_status', 20);
            $table->integer('days_for_maintenance');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_appointments');
        Schema::dropIfExists('doctors');
        Schema::dropIfExists('med_receipes');
        Schema::dropIfExists('emergencies');
        Schema::dropIfExists('hosp_beds');
        Schema::dropIfExists('ambulances');
        Schema::dropIfExists('med_equipments');
    }
};
