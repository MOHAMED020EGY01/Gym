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
        Schema::create('std_sb_fkeys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscriber_id')->constrained('subscribers')->cascadeOnDelete();
            $table->foreignId('standard_subscription_id')->constrained('standard_subscriptions')->cascadeOnDelete();
            $table->string('AttendanceLessons')->default(0);
            $table->boolean('is_active')->default(false);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('paid', 15, 2)->default(0);
            $table->index(['subscriber_id', 'standard_subscription_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('std_sb_fkeys', function (Blueprint $table) {
            $table->dropForeign(['subscriber_id']); 
            $table->dropForeign(['standard_subscription_id']); 
        });
        Schema::dropIfExists('std_sb_fkeys');
    }
};
