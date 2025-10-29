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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'employee'])->default('employee')->after('email');
            $table->string('mobile')->nullable()->after('email');
            $table->string('personal_email')->nullable()->after('mobile');
            $table->string('designation')->nullable()->after('personal_email');
            $table->string('city')->nullable()->after('designation');
            $table->date('date_of_birth')->nullable()->after('city');
            $table->string('profile_picture')->nullable()->after('date_of_birth');
            $table->boolean('is_active')->default(true)->after('profile_picture');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'mobile', 'personal_email', 'designation', 'city', 'date_of_birth', 'profile_picture', 'is_active']);
        });
    }
};
