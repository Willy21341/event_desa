<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class LogServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Create log_activities table if it doesn't exist
        if (!Schema::hasTable('log_activities')) {
            try {
                Schema::create('log_activities', function ($table) {
                    $table->increments('id');
                    $table->string('description');
                    $table->nullableMorphs('subject');
                    $table->nullableMorphs('causer');
                    $table->json('properties')->nullable();
                    $table->timestamps();
                });
                Log::info('Created log_activities table');
            } catch (\Exception $e) {
                Log::error('Failed to create log_activities table: ' . $e->getMessage());
            }
        }

        // Function to log activity
        if (!function_exists('log_activity')) {
            function log_activity($description, $properties = [])
            {
                try {
                    DB::table('log_activities')->insert([
                        'description' => $description,
                        'properties' => json_encode($properties),
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                } catch (\Exception $e) {
                    Log::error('Failed to log activity: ' . $e->getMessage());
                }
            }
        }
    }
}
