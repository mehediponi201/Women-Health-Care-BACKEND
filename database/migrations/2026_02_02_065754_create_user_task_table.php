<?php

/**
 * -------------------------------------------------------------------------------------------------
 * Migration: Create User Task Pivot Table
 * -------------------------------------------------------------------------------------------------
 *
 * This migration creates the `user_task` table which acts as a pivot table
 * between users and monthly tasks. It is used to track the task completion
 * status of each user for a specific monthly task.
 *
 * Table Structure:
 * - id                : Primary key
 * - user_id           : References users.id
 * - monthly_task_id   : References monthly_task.id
 * - status            : Task status (pending | completed)
 * - created_at        : Record creation timestamp
 * - updated_at        : Record update timestamp
 *
 * Relationships:
 * - user_id         → users (CASCADE on delete)
 * - monthly_task_id → monthly_task (CASCADE on delete)
 *
 * Author      : Mehedi Hasan Poni
 * Created On  : 2026-02-02
 * Version     : 0.0.1
 * Change Type : Initial
 *
 * Notes:
 * - This table supports many-to-many-like behavior with additional metadata (status).
 * - Designed for task tracking and progress management.
 *
 * -------------------------------------------------------------------------------------------------
 */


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
        Schema::create('user_task', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('monthly_task_id');
            $table->foreign('monthly_task_id')->references('id')->on('monthly_task')->onDelete('cascade');
            $table->enum('status', ['pending', 'completed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_task');
    }
};
