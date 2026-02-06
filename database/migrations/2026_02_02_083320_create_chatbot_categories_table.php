<?php

/**
 * -----------------------------------------------------------------------------------------------------
 * Migration: Create Chatbot Categories Table
 * -----------------------------------------------------------------------------------------------------
 * Description:
 * This migration is responsible for creating the `chatbot_categories` table.
 * The table supports hierarchical (parent-child) category relationships
 * using a self-referencing foreign key.
 *
 * Table Structure:
 * - id           : Primary key
 * - title        : Category title (nullable)
 * - parent_id    : References id of the same table (for nested categories)
 * - created_at   : Record creation timestamp
 * - updated_at   : Record update timestamp
 *
 * Author        : Mehedi Hasan Poni
 * Created Date  : 2026-02-02
 * Version       : 0.0.1
 * Change Log    :
 *   - Initial creation of chatbot_categories table
 *   - Added self-referencing foreign key for parent-child relationship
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
     * This method creates the chatbot_categories table with
     * a self-referencing foreign key to support nested categories.
     *
     */
    public function up(): void
    {
        Schema::create( 'chatbot_categories', function ( Blueprint $table ) {
            $table->id();
            $table->string( 'title' )->nullable();
            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('chatbot_categories')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists( 'chatbot_categories' );
    }
};
