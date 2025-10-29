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
        Schema::create('leave_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('year');
            
            // Annual entitlements (credits)
            $table->decimal('casual_total', 4, 1)->default(12); // 12 casual leaves per year
            $table->decimal('earned_total', 4, 1)->default(12); // 12 earned leaves per year  
            $table->decimal('sick_total', 4, 1)->default(7);    // 7 sick leaves per year
            
            // Used leaves
            $table->decimal('casual_used', 4, 1)->default(0);
            $table->decimal('earned_used', 4, 1)->default(0);
            $table->decimal('sick_used', 4, 1)->default(0);
            
            // Carry forward from previous year (only earned leaves carry forward)
            $table->decimal('earned_carried_forward', 4, 1)->default(0);
            
            // Half day tracking (only 1 half-day leave allowed per month)
            $table->json('half_day_months_used')->nullable(); // Array of months where half-day was used
            
            $table->timestamps();
            
            // Unique constraint - one balance record per user per year
            $table->unique(['user_id', 'year']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_balances');
    }
};
