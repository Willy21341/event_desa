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
        Schema::table('events', function (Blueprint $table) {
            // Add video contest specific fields
            $table->boolean('is_video_contest')->default(false)->after('category');
            $table->integer('max_videos_per_participant')->nullable()->after('is_video_contest');
            $table->dateTime('video_upload_start')->nullable()->after('max_videos_per_participant');
            $table->dateTime('video_upload_end')->nullable()->after('video_upload_start');
            $table->dateTime('voting_start')->nullable()->after('video_upload_end');
            $table->dateTime('voting_end')->nullable()->after('voting_start');
            $table->text('video_contest_rules')->nullable()->after('voting_end');
            $table->json('video_categories')->nullable()->after('video_contest_rules');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'is_video_contest',
                'max_videos_per_participant',
                'video_upload_start',
                'video_upload_end',
                'voting_start',
                'voting_end',
                'video_contest_rules',
                'video_categories'
            ]);
        });
    }
};
