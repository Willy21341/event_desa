<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This migration deprecates voting period fields and sets them to null
     * as we now use simplified voting (active immediately after approval)
     */
    public function up(): void
    {
        // Set all existing voting periods to null since we're using simplified voting
        DB::table('events')->update([
            'voting_start' => null,
            'voting_end' => null,
        ]);

        // Add comment to table about the change
        DB::statement("ALTER TABLE events COMMENT = 'Updated: voting_start and voting_end deprecated - voting active immediately after approval'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to revert since we're not dropping columns
        // Just remove the comment
        DB::statement("ALTER TABLE events COMMENT = ''");
    }
};
