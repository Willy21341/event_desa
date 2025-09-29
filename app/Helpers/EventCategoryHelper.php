<?php

namespace App\Helpers;

class EventCategoryHelper
{
    /**
     * Get color based on event category (case-insensitive)
     */
    public static function getCategoryColor($category)
    {
        // Normalize the category name for consistent matching
        $normalizedCategory = trim(strtolower($category));

        // Map categories to colors (with lowercase keys for case-insensitive matching)
        $colors = [
            // English categories
            'festival' => '#4CAF50',    // Green
            'bazaar' => '#2196F3',      // Blue
            'concert' => '#9C27B0',     // Purple
            'exhibition' => '#FF9800',  // Orange
            'conference' => '#795548',  // Brown
            'workshop' => '#607D8B',    // Blue Grey
            'sports' => '#F44336',      // Red
            'community' => '#009688',   // Teal
            'competition' => '#F44336', // Red (same as Sports)

            // Indonesian categories
            'kompetisi' => '#F44336',   // Red (same as Sports)
            'pameran' => '#FF9800',     // Orange (same as Exhibition)
            'seminar' => '#795548',     // Brown (same as Conference)
            'pelatihan' => '#607D8B',   // Blue Grey (same as Workshop)
            'pertunjukan' => '#9C27B0', // Purple (same as Concert)
            'pasar' => '#2196F3',       // Blue (same as Bazaar)
            'kegiatan sosial' => '#009688', // Teal (same as Community)
            'budaya' => '#4CAF50',      // Green (same as Festival)

            // Add more mappings for other possible categories here
        ];

        // Return color for category or default if not found
        return $colors[$normalizedCategory] ?? '#3788d8'; // Default blue
    }

    /**
     * Get display name for category in current locale
     */
    public static function getCategoryDisplayName($category)
    {
        $normalizedCategory = trim(strtolower($category));

        $displayNames = [
            'festival' => 'Festival',
            'bazaar' => 'Bazaar',
            'concert' => 'Konser',
            'exhibition' => 'Pameran',
            'conference' => 'Konferensi',
            'workshop' => 'Workshop',
            'sports' => 'Olahraga',
            'community' => 'Komunitas',
            'kompetisi' => 'Kompetisi',
            'pameran' => 'Pameran',
            'seminar' => 'Seminar',
            'pelatihan' => 'Pelatihan',
            'pertunjukan' => 'Pertunjukan',
            'pasar' => 'Pasar',
            'kegiatan sosial' => 'Kegiatan Sosial',
            'budaya' => 'Budaya',
        ];

        return $displayNames[$normalizedCategory] ?? $category; // Return original if not found
    }

    /**
     * Get all category colors
     */
    public static function getAllCategoryColors()
    {
        return [
            'Festival/Budaya' => '#4CAF50',
            'Bazaar/Pasar' => '#2196F3',
            'Concert/Pertunjukan' => '#9C27B0',
            'Exhibition/Pameran' => '#FF9800',
            'Conference/Seminar' => '#795548',
            'Workshop/Pelatihan' => '#607D8B',
            'Sports/Kompetisi' => '#F44336',
            'Community/Kegiatan Sosial' => '#009688',
            'Lainnya' => '#3788d8',
        ];
    }

    /**
     * Get all available categories
     */
    public static function getAllCategories()
    {
        return [
            'Competition',
            'Exhibition',
            'Concert',
            'Seminar',
            'Festival',
        ];
    }
}
