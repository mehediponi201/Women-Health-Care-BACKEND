<?php

/**
 * ----------------------------------------------------------------------------------------------------
 * Migration: Create Monthly Task Table
 * ----------------------------------------------------------------------------------------------------
 *
 * This migration is responsible for creating the `monthly_task` table.
 * The table stores monthly task information for users, including task
 * title, description, month reference, and active status.
 *
 * Table Structure:
 * - id           : Primary key
 * - user_id      : Foreign key referencing users.id
 * - title        : Task title (nullable)
 * - description  : Detailed task description (nullable)
 * - month        : Month identifier in YYYY-MM format (e.g. 2026-02)
 * - is_active    : Task active status (default: true)
 * - timestamps   : created_at and updated_at
 *
 * Relationships:
 * - Each monthly task belongs to a user
 * - Cascade delete is applied on user deletion
 *
 * ----------------------------------------------------------------------------------------------------
 * Author        : Mehedi Hasan Poni
 * Created On    : 2026-02-02
 * Version       : 0.0.1
 * Change Type   : Initial
 * ----------------------------------------------------------------------------------------------------
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     /**
     * Run the migrations.
     *
     * Creates the `monthly_task` table with required columns
     * and establishes a foreign key relationship with users table.
     */
    public function up(): void
    {
        Schema::create('monthly_task', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string( 'title' )->nullable();
            $table->text( 'description' )->nullable();
            $table->string( 'month' )->nullable(); // e.g. 2026-02
            $table->boolean( 'is_active' )->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_task');
    }
};
