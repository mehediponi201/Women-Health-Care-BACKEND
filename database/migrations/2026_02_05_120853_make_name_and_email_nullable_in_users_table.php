<?php 

/**
 * -----------------------------------------------------------------------------------------------------
 * Migration: Make 'name' and 'email' columns nullable in 'users' table
 * -----------------------------------------------------------------------------------------------------
 * This migration modifies the 'users' table by allowing the 'name' and 'email' columns to be nullable.
 * This can be useful when you want to allow user records without requiring these fields initially.
 *
 * Reversible: Yes. The 'down' method will revert these columns back to non-nullable.
 *
 * Usage:
 *   php artisan migrate         -> Apply the migration
 *   php artisan migrate:rollback -> Revert the migration
 *
 * -----------------------------------------------------------------------------------------------------
 * Modification History:
 * -----------------------------------------------------------------------------------------------------
 * Author           | Date       | Change Type | Version | Changes Made
 * -----------------------------------------------------------------------------------------------------
 * Mehedi Hasan Poni | 2026-02-07 | Initial     | 0.0.1   | Created migration to make 'name' and 'email' nullable
 * -----------------------------------------------------------------------------------------------------
 */


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Makes 'name' and 'email' columns nullable in 'users' table.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->nullable()->change();
            $table->string('email')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->nullable(false)->change();
            $table->string('email')->nullable(false)->change();
        });
    }
};
