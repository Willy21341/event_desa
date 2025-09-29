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
        Schema::table('form_templates', function (Blueprint $table) {
            // Add video contest specific fields
            $table->boolean('is_video_contest')->default(false)->after('type');
            $table->integer('max_videos_per_submission')->default(1)->after('is_video_contest');
            $table->json('allowed_video_categories')->nullable()->after('max_videos_per_submission');
            $table->text('video_submission_rules')->nullable()->after('allowed_video_categories');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('form_templates', function (Blueprint $table) {
            $table->dropColumn([
                'is_video_contest',
                'max_videos_per_submission',
                'allowed_video_categories',
                'video_submission_rules'
            ]);
        });
    }
};
