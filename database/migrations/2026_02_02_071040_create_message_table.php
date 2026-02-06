<?php

/**
 * -----------------------------------------------------------------------------------------------------
 * Migration: Create Messages Table
 * -----------------------------------------------------------------------------------------------------
 * Description:
 * This migration creates the `messages` table which is responsible for storing
 * chat messages for a specific chat session. Each message belongs to a chat
 * session and is sent by a registered user.
 *
 * Table Relations:
 * - chat_session_id → chat_session.id (Cascade on delete)
 * - sender_id       → users.id (Cascade on delete)
 *
 * Columns:
 * - id               : Primary key
 * - chat_session_id  : References the chat session
 * - sender_id        : References the user who sent the message
 * - message          : Text message content (nullable)
 * - file             : Optional attachment/file path (nullable)
 * - created_at       : Message creation timestamp
 * - updated_at       : Message update timestamp
 *
 * Author      : Mehedi Hasan Poni
 * Created On  : 2026-02-02
 * Version     : 0.0.1
 * Change Log  :
 *   - Initial creation of messages table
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
     * Creates the `messages` table with proper foreign key
     * relationships for chat sessions and users.
     */
    public function up(): void
    {
        Schema::create('message', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('chat_session_id');
            $table->foreign('chat_session_id')->references('id')->on('chat_session')->onDelete('cascade');
            $table->unsignedBigInteger('sender_id');
            $table->foreign('sender_id')->references('id')->on('users')->onDelete('cascade');
            $table->text('message')->nullable();
            $table->string('file')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('message');
    }
};
