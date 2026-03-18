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
        Schema::create('patients', function (Blueprint $table) {
            $table->id('patient_id');
            $table->string('name', 100);
            $table->integer('age');
            $table->enum('gender', ['M', 'F', 'Other']);
            $table->string('eps', 50);
            $table->date('admission_date');
        });

        Schema::create('medical_records', function (Blueprint $table) {
            $table->id('record_id');
            $table->string('disease', 100);
            $table->string('allergies', 100);
            $table->foreignId('patient_id')->references('patient_id')->on('patients')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
        Schema::dropIfExists('medical_records');
    }
};
