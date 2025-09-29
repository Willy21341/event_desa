<?php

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
        Schema::create('video_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('youtube_video_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');

            // Google OAuth user information
            $table->string('google_user_id')->nullable();
            $table->string('google_email')->nullable();
            $table->string('google_name')->nullable();

            // Like tracking
            $table->boolean('is_liked')->default(true);
            $table->string('youtube_like_id')->nullable(); // YouTube API like ID
            $table->timestamp('liked_at')->nullable();
            $table->timestamp('synced_at')->nullable();

            // IP tracking for security
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();

            $table->timestamps();

            // Unique constraint to prevent duplicate likes
            $table->unique(['youtube_video_id', 'user_id']);
            $table->unique(['youtube_video_id', 'google_user_id']);

            // Indexes
            $table->index(['youtube_video_id', 'is_liked']);
            $table->index('google_user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_likes');
    }
};
