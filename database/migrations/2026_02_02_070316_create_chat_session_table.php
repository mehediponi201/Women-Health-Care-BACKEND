<?php

/**
 * ----------------------------------------------------------------------------------------------------
 * Migration: Create Chat Session Table
 * ----------------------------------------------------------------------------------------------------
 * Description:
 * This migration creates the `chat_session` table which is used to manage
 * one-to-one chat sessions between users and counselors.
 *
 * The table maintains:
 * - Relationship between users and counselors
 * - Current chat session status (active / closed)
 * - Timestamps for tracking session lifecycle
 *
 * ----------------------------------------------------------------------------------------------------
 * Author        : Mehedi Hasan Poni
 * Created On    : 2026-02-02
 * Change Type   : Initial
 * Version       : 0.0.1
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
     * Creates the `chat_session` table with:
     * - Primary key
     * - Foreign keys for users and counselors
     * - Status column to track chat state
     * - Laravel default timestamps
     *
     */
    public function up(): void
    {
        Schema::create( 'chat_session', function ( Blueprint $table ) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('counselor_id');
            $table->foreign('counselor_id')->references('id')->on('counselors')->onDelete('cascade');
            $table->enum( 'status', [ 'active', 'closed' ])->default( 'active' );
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists( 'chat_session' );
    }
};
