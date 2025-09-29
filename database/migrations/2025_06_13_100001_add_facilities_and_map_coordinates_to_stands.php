<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stands', function (Blueprint $table) {
            $table->text('facilities')->nullable()->after('location');
            $table->string('map_coordinates')->nullable()->after('facilities');
            $table->string('image')->nullable()->after('map_coordinates');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stands', function (Blueprint $table) {
            $table->dropColumn(['facilities', 'map_coordinates', 'image']);
        });
    }
};
