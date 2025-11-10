<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        // =========================
        // 1. Tabel employees
        // =========================
        Schema::create('employees', function (Blueprint $table) {
    $table->bigIncrements('employee_id');
    $table->string('name', 100);
    $table->string('department', 100)->nullable();
    $table->string('email', 100)->nullable();
    $table->timestamps();
});


        // =========================
        // 2. Tabel hazard_report
        // =========================
        Schema::create('hazard_report', function (Blueprint $table) {
    $table->id('hazard_id');
    $table->unsignedBigInteger('employee_id');
    $table->foreign('employee_id')->references('employee_id')->on('employees')->onDelete('cascade');
    $table->string('hazard_title', 200);
    $table->text('hazard_description')->nullable();
    $table->text('probability_accident')->nullable();
    $table->enum('risk_level', ['Acceptable', 'Tolerable', 'Unacceptable'])->default('Unacceptable');
    $table->text('recommendation')->nullable();
    $table->timestamp('report_date')->useCurrent();
    $table->timestamps();
});


        // =========================
        // 3. Tabel audit_form
        // =========================
        Schema::create('audit_form', function (Blueprint $table) {
    $table->id('audit_id');
    $table->unsignedBigInteger('hazard_id');
    $table->foreign('hazard_id')->references('hazard_id')->on('hazard_report')->onDelete('cascade');
    $table->string('criteria_code', 50)->nullable();
    $table->text('finding_description')->nullable();
    $table->text('gap_finding')->nullable();
    $table->text('root_cause')->nullable();
    $table->text('related_hazard')->nullable();
    $table->text('action_plan')->nullable();
    $table->string('process_owner', 100)->nullable();
    $table->date('due_date')->nullable();
    $table->enum('status', ['Reported', 'Open', 'In Progress', 'Verified', 'Closed'])->default('Reported');
    $table->text('remarks')->nullable();
    $table->timestamps();
});

    }

    /**
     * Balikkan migrasi (rollback).
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_form');
        Schema::dropIfExists('hazard_report');
        Schema::dropIfExists('employees');
    }
};
