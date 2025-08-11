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
        Schema::create('payrolls', function (Blueprint $table) {
            $table->string('employee_date')->primary();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->unsignedFloat('amount_due')->nullable();
            $table->unsignedFloat('paid_salary')->nullable();
            $table->date('date');
            $table->unique(['employee_id','date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
