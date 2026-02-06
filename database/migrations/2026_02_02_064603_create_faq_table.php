<?php

/**
 * -------------------------------------------------------------------------------------------------
 * Migration File: CreateFaqTable
 * -------------------------------------------------------------------------------------------------
 *
 * Description:
 * This migration is responsible for creating the `faq` table, which stores
 * frequently asked questions and their corresponding answers.
 *
 * Table Structure:
 * - id         : Primary key
 * - question   : FAQ question (nullable)
 * - answer     : FAQ answer (nullable)
 * - timestamps : created_at and updated_at columns
 *
 * -------------------------------------------------------------------------------------------------
 * Modification History
 * -------------------------------------------------------------------------------------------------
 * Author               | Date       | Change Type | Version | Description
 * -------------------------------------------------------------------------------------------------
 * Mehedi Hasan Poni    | 2026-02-02 | Initial     | 0.0.1   | Created FAQ table migration
 * -------------------------------------------------------------------------------------------------
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * This method creates the `faq` table in the database.
     *
     */
    public function up(): void
    {
        Schema::create('faq', function (Blueprint $table) {
            $table->id();
            $table->string( 'question' )->nullable();
            $table->text( 'answer' )->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists( 'faq' );
    }
};
