<?php

/**
 * -----------------------------------------------------------------------------------------------------
 * Migration: Create Counselors Table
 * -----------------------------------------------------------------------------------------------------
 * Description:
 * This migration is responsible for creating the `counselors` table.
 * The table stores counselor-specific profile information and maintains
 * a relationship with the users table.
 *
 * Table Purpose:
 * - Link counselors with users
 * - Store counselor specialization, qualification, and bio
 * - Track counselor availability status (online/offline)
 *
 * Author        : Mehedi Hasan Poni
 * Created Date : 2026-02-02
 * Version      : 0.0.1
 * Change Log   :
 *   - Initial creation of counselors table with user relationship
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
     * This method creates the `counselors` table with all required columns
     * and defines a foreign key relationship with the `users` table.
     */
    public function up(): void
    {
        Schema::create('counselors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string( 'specialization' )->nullable();
            $table->string( 'qualification' )->nullable();
            $table->text( 'bio' )->nullable();
            $table->enum( 'availability_status', [ 'online', 'offline' ])->default( 'online' );
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists( 'counselors' );
    }
};
