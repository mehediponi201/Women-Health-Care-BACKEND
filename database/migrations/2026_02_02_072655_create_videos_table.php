<?php

/**
 * ----------------------------------------------------------------------------------------------------
 * Migration File: create_videos_table
 * ----------------------------------------------------------------------------------------------------
 * Description:
 * This migration is responsible for creating the `videos` table.
 * The table stores video-related information such as title, category,
 * description, video URL, total views, and timestamps.
 *
 * ----------------------------------------------------------------------------------------------------
 * Modification History
 * ----------------------------------------------------------------------------------------------------
 * Author               | Date       | Change Type | Version | Description
 * ----------------------------------------------------------------------------------------------------
 * Mehedi Hasan Poni    | 2026-02-02 | Initial     | 0.0.1   | Created videos table migration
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
     * Creates the `videos` table with necessary columns
     * for storing video metadata.
     */
    public function up(): void
    {
        Schema::create('videos', function ( Blueprint $table ) {
            $table->id();
            $table->string( 'title' )->nullable();
            $table->text( 'category' )->nullable();
            $table->text( 'description' )->nullable();
            $table->string( 'video_url' )->nullable();
            $table->unsignedBigInteger( 'views' )->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists( 'videos' );
    }
};
