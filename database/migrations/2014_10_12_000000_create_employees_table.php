<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            $table->string('name',100);
            $table->string('phone', 15)->unique();
            $table->enum('status',['active','inactive']);
            $table->enum('type_salary',['daily','weekly','monthly']);
            $table->unsignedFloat('amount_due')->nullable();
            $table->string('password');

            $table->text('two_factor_secret')->nullable();
            $table->text('two_factor_recovery_codes')->nullable();
            $table->timestamp('two_factor_confirmed_at')->nullable();
            
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
            $table->timestamp('lastActive')->nullable();
            $table->timestamp('restored_at')->nullable();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
