<?php

/**
 * Class UpdateUsersTable
 *
 * This migration updates the 'users' table by adding additional columns
 * required for enhanced user management and functionality.
 *
 * Added columns:
 * - dob: User's date of birth (nullable)
 * - phone: User's contact number (nullable)
 * - role: Enum field to specify user role ('user', 'counselor', 'admin'), defaults to 'user'
 * - language: Preferred language of the user, defaults to 'en'
 * - last_seen_at: Timestamp of the user's last activity (nullable)
 * - is_active: Boolean flag to indicate if the user account is active, defaults to true
 *
 * The down() method will drop these columns if the migration is rolled back.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * This method adds new columns to the 'users' table:
     * - dob, phone, role, language, last_seen_at, is_active
     */
    
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->date('dob')->nullable();
            $table->string('phone')->nullable();
            $table->enum('role', ['user', 'counselor', 'admin'])->default('user');
            $table->string('language')->default('en');
            $table->timestamp('last_seen_at')->nullable();
            $table->boolean('is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
             $table->dropColumn(['dob', 'phone', 'role', 'language', 'last_seen_at', 'is_activate']);
        });
    }
};
