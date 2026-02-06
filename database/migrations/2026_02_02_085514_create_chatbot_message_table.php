<?php

/**
 * -----------------------------------------------------------------------------
 * Migration: Create Chatbot Messages Table
 * -----------------------------------------------------------------------------
 *
 * This migration is responsible for creating the `chatbot_message` table.
 * The table stores individual messages exchanged between a user and a chatbot
 * within a chatbot session.
 *
 * Each message belongs to a chatbot session and can be sent either by
 * the user or the bot.
 *
 * -----------------------------------------------------------------------------
 * Author        : Mehedi Hasan Poni
 * Created On    : 2026-02-02
 * Version       : 0.0.1
 * Change Log    : Initial creation of chatbot_message table
 * -----------------------------------------------------------------------------
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     /**
     * Run the migrations.
     *
     * Creates the chatbot_message table with:
     * - Foreign key reference to chatbot_session table
     * - Sender type (bot or user)
     * - Message content
     * - Timestamps
     */
    
    public function up(): void
    {
        Schema::create('chatbot_message', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('chatbot_session_id');
            $table->foreign('chatbot_session_id')->references('id')->on('chatbot_session')->onDelete('cascade');
            $table->enum('sender', ['bot', 'user'])->default('user');
            $table->text('message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chatbot_message');
    }
};
