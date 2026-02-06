<?php

/**
 * -----------------------------------------------------------------------------------------------------
 * Migration: Create Chatbot Sessions Table
 * -----------------------------------------------------------------------------------------------------
 * This migration creates the `chatbot_session` table which stores
 * individual chatbot sessions for users. Each session is linked
 * to a user and a chatbot category, and has a status to indicate
 * whether the session is active or closed.
 *
 * Table Columns:
 * - id: Primary key of the session.
 * - user_id: Foreign key linking to the `users` table (cascade on delete).
 * - current_category_id: Foreign key linking to the `chatbot_categories` table (nullable, cascade on delete).
 * - status: Enum indicating session state ('active' or 'closed', default 'active').
 * - created_at, updated_at: Timestamps managed by Laravel.
 *
 * -----------------------------------------------------------------------------------------------------
 * Modification History
 * -----------------------------------------------------------------------------------------------------
 * Author: Mehedi Hasan Poni
 * Date: 2026-02-02
 * Version: 0.0.1
 * Change Type: Initial
 * Changes Made: Created migration to set up the `chatbot_session` table with foreign keys and status.
 * -----------------------------------------------------------------------------------------------------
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
        Schema::create('chatbot_session', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('current_category_id');
            $table->foreign('current_category_id')->references('id')->on('chatbot_categories')->onDelete('cascade')->nullable();
            $table->enum('status', ['active', 'closed'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chatbot_session');
    }
};
