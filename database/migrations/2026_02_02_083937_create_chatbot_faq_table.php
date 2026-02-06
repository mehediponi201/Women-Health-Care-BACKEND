<?php

/**
 * ----------------------------------------------------------------------------------------------------
 * Migration: Create Chatbot FAQ Table
 * ----------------------------------------------------------------------------------------------------
 * This migration is responsible for creating the `chatbot_faq` table, which stores
 * frequently asked questions and their corresponding answers for the chatbot system.
 *
 * Table Relations:
 * - Each FAQ belongs to a chatbot category.
 * - The `category_id` column references the `chatbot_categories` table.
 * - On category deletion, related FAQs will be deleted automatically (cascade).
 *
 * Author        : Mehedi Hasan Poni
 * Package       : Mehedi\LitePhp
 * Layer         : Database Migration
 * Created On    : 2026-02-02
 * Version       : 0.0.1
 *
 * Modification History:
 * ----------------------------------------------------------------------------------------------------
 * Author              | Date        | Version | Change Type | Description
 * ----------------------------------------------------------------------------------------------------
 * Mehedi Hasan Poni   | 2026-02-02  | 0.0.1   | Initial     | Created chatbot_faq table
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
     * Creates the `chatbot_faq` table with the following columns:
     * - id              : Primary key
     * - category_id     : Foreign key referencing chatbot_categories table
     * - question        : FAQ question text (nullable)
     * - answer          : FAQ answer content (nullable)
     * - created_at      : Record creation timestamp
     * - updated_at      : Record update timestamp
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('chatbot_faq', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')->references('id')->on('chatbot_categories')->onDelete('cascade');
            $table->string('question')->nullable();
            $table->text('answer')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chatbot_faq');
    }
};
