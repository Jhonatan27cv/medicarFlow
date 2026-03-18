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
        Schema::create('laboratories', function (Blueprint $table) {
            $table->id('lab_id');
            $table->string('exam_type', 50);
            $table->string('result', 20);
            $table->date('date');
        });

        Schema::create('billings', function (Blueprint $table) {
            $table->id('bill_id');
            $table->string('payment_method', 50);
            $table->decimal('amount', 10, 2);
            $table->date('date');
        });

        Schema::create('pqr_complaints', function (Blueprint $table) {
            $table->id('pqr_id');
            $table->string('type', 50);
            $table->string('status', 20);
            $table->foreignId('patient_id')->references('patient_id')->on('patients')->onDelete('cascade');
            $table->date('date');
        });

        Schema::create('suppliers', function (Blueprint $table) {
            $table->id('supplier_id');
            $table->string('supplier_name', 100);
            $table->decimal('debt_amount', 10, 2);
            $table->integer('calification');
        });

        Schema::create('toilet_supplies', function (Blueprint $table) {
            $table->id('toilet_id');
            $table->string('article', 50);
            $table->integer('quantity');
            $table->string('usage_area', 50);
        });

        Schema::create('paysheet_pers', function (Blueprint $table) {
            $table->id('paysheet_id');
            $table->string('charge', 50);
            $table->decimal('salary', 10, 2);
            $table->integer('faults');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laboratories');
        Schema::dropIfExists('billings');
        Schema::dropIfExists('pqr_complaints');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('toilet_supplies');
        Schema::dropIfExists('paysheet_pers');
    }
};
