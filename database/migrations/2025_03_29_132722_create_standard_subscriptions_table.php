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
        Schema::create('standard_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('name',100);
            $table->integer('lessons');
            $table->decimal('price', 15, 2);
            $table->integer('duration');
            $table->enum('duration_unit',['day','week','month','year'])
            ->default('day');

            $table->timestamps();
            $table->softDeletes();
            $table->timestamp('restored_at')->nullable();
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('standard_subscribtions');
    }
};
