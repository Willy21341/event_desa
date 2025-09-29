<?php

namespace App\Helpers;

class MapsHelper
{
    /**
     * Convert Google Maps share link or address to embed iframe
     *
     * @param string $location
     * @return string|null
     */
    public static function convertToEmbed($location)
    {
        // Try to get the embed URL
        $embedUrl = self::extractEmbedUrl($location);

        if (!$embedUrl) {
            return null;
        }

        // Return the iframe HTML
        return '<iframe src="' . $embedUrl . '" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
    }

    /**
     * Check if input is a Google Maps link
     *
     * @param string $input
     * @return bool
     */
    public static function isGoogleMapsLink($input)
    {
        $patterns = [
            '/maps\.app\.goo\.gl/',
            '/google\.com\/maps/',
            '/maps\.google\.com/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $input)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if input looks like an address (contains street indicators)
     *
     * @param string $input
     * @return bool
     */
    public static function isAddress($input)
    {
        // Check for common Indonesian address patterns
        $addressPatterns = [
            '/\bJl\.\s/',           // Jl. (Jalan)
            '/\bJalan\s/',          // Jalan
            '/\bKec\.\s/',          // Kec. (Kecamatan)
            '/\bKecamatan\s/',      // Kecamatan
            '/\bKabupaten\s/',      // Kabupaten
            '/\bKota\s/',           // Kota
            '/\bDesa\s/',           // Desa
            '/\bKelurahan\s/',      // Kelurahan
            '/\bRT\s/',             // RT
            '/\bRW\s/',             // RW
            '/\b\d{5}\b/',          // Postal code (5 digits)
        ];

        foreach ($addressPatterns as $pattern) {
            if (preg_match($pattern, $input)) {
                return true;
            }
        }

        return false;
    }
    /**
     * Extract embed URL from Google Maps link or address
     *
     * @param string $input
     * @return string|null
     */
    private static function extractEmbedUrl($input)
    {
        // If it's an address (not a URL), convert to search embed
        if (!self::isGoogleMapsLink($input) && self::isAddress($input)) {
            $encodedAddress = urlencode($input);
            return "https://maps.google.com/maps?q={$encodedAddress}&output=embed";
        }

        // For goo.gl links, try to resolve them more accurately
        if (strpos($input, 'maps.app.goo.gl') !== false) {
            // Try to resolve the short URL to get more accurate results
            $resolvedUrl = self::resolveShortUrl($input);

            if ($resolvedUrl && $resolvedUrl !== $input && self::isGoogleMapsLink($resolvedUrl)) {
                // If resolved successfully, extract from the resolved URL
                return self::extractFromResolvedUrl($resolvedUrl);
            }

            // Fallback: use the original URL as search query
            return "https://maps.google.com/maps?q=" . urlencode($input) . "&output=embed";
        }

        // For regular Google Maps URLs with coordinates
        if (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $input, $matches)) {
            $lat = $matches[1];
            $lng = $matches[2];
            return "https://maps.google.com/maps?q={$lat},{$lng}&output=embed";
        }

        // Handle data parameter from Google Maps URLs (more accurate than place names)
        if (preg_match('/!1s([^!]+)/', $input, $matches)) {
            $placeId = $matches[1];
            return "https://maps.google.com/maps?cid={$placeId}&output=embed";
        }

        // Handle place names from Google Maps URLs
        if (preg_match('/place\/([^\/\?&]+)/', $input, $matches)) {
            $placeName = urldecode($matches[1]);
            $encodedPlace = urlencode($placeName);
            return "https://maps.google.com/maps?q={$encodedPlace}&output=embed";
        }

        // Handle search queries in URLs
        if (preg_match('/[?&]q=([^&]+)/', $input, $matches)) {
            $query = urldecode($matches[1]);
            $encodedQuery = urlencode($query);
            return "https://maps.google.com/maps?q={$encodedQuery}&output=embed";
        }

        // For any other google maps URL, try the generic approach
        if (strpos($input, 'google.com/maps') !== false || strpos($input, 'maps.google.com') !== false) {
            // If it's already a google maps URL, just add output=embed
            $separator = strpos($input, '?') !== false ? '&' : '?';
            return $input . $separator . 'output=embed';
        }

        // If nothing matches but it looks like a location name, try search
        if (strlen(trim($input)) > 3) {
            $encodedInput = urlencode($input);
            return "https://maps.google.com/maps?q={$encodedInput}&output=embed";
        }

        return null;
    }

    /**
     * Extract embed URL from a resolved Google Maps URL
     *
     * @param string $resolvedUrl
     * @return string|null
     */
    private static function extractFromResolvedUrl($resolvedUrl)
    {
        // Extract coordinates from resolved URL (most accurate)
        if (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $resolvedUrl, $matches)) {
            $lat = $matches[1];
            $lng = $matches[2];

            // Also try to extract zoom level for better accuracy
            $zoom = 15; // default
            if (preg_match('/@-?\d+\.\d+,-?\d+\.\d+,(\d+)z/', $resolvedUrl, $zoomMatches)) {
                $zoom = min(21, max(1, intval($zoomMatches[1]))); // Clamp between 1-21
            }

            return "https://maps.google.com/maps?q={$lat},{$lng}&z={$zoom}&output=embed";
        }

        // Extract place ID if available (very accurate)
        if (preg_match('/!1s([^!]+)/', $resolvedUrl, $matches)) {
            $placeId = $matches[1];
            return "https://maps.google.com/maps?cid={$placeId}&output=embed";
        }

        // Extract place name from URL
        if (preg_match('/place\/([^\/\?&%]+)/', $resolvedUrl, $matches)) {
            $placeName = urldecode($matches[1]);
            $placeName = str_replace('+', ' ', $placeName);
            $encodedPlace = urlencode($placeName);
            return "https://maps.google.com/maps?q={$encodedPlace}&output=embed";
        }

        // Extract query parameter
        if (preg_match('/[?&]q=([^&]+)/', $resolvedUrl, $matches)) {
            $query = urldecode($matches[1]);
            $encodedQuery = urlencode($query);
            return "https://maps.google.com/maps?q={$encodedQuery}&output=embed";
        }

        // Fallback: use the resolved URL as search
        return "https://maps.google.com/maps?q=" . urlencode($resolvedUrl) . "&output=embed";
    }

    /**
     * Try to resolve a shortened URL by following redirects
     *
     * @param string $url
     * @return string|null
     */
    private static function resolveShortUrl($url)
    {
        try {
            // Initialize cURL with better options
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HEADER, false);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36');

            // Add headers to mimic a real browser request
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
                'Accept-Language: en-US,en;q=0.5',
                'Accept-Encoding: gzip, deflate',
                'Connection: keep-alive',
                'Upgrade-Insecure-Requests: 1',
            ]);

            $response = curl_exec($ch);
            $finalUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);

            // Return the final URL if successful and it's a Google Maps URL
            if ($httpCode >= 200 && $httpCode < 400 && $finalUrl && empty($error)) {
                // Ensure the resolved URL is a Google Maps URL
                if (strpos($finalUrl, 'google.com/maps') !== false || strpos($finalUrl, 'maps.google.com') !== false) {
                    return $finalUrl;
                }
            }
        } catch (\Exception $e) {
            // Log error if needed, but continue with fallback
            error_log("Failed to resolve Google Maps URL: " . $e->getMessage());
        }

        return null;
    }

    /**
     * Extract place ID from shortened URL (simplified approach)
     *
     * @param string $url
     * @return string|null
     * @deprecated This method is no longer used
     */
    private static function extractPlaceIdFromShortUrl($url)
    {
        // This method is kept for backward compatibility but is no longer used
        return null;
    }

    /**
     * Check if the given string is already an embed iframe
     *
     * @param string $content
     * @return bool
     */
    public static function isEmbedIframe($content)
    {
        return strpos($content, '<iframe') !== false && strpos($content, 'google.com/maps/embed') !== false;
    }

    /**
     * Process location field - convert to embed if it's a maps link or address
     *
     * @param string $location
     * @return string
     */
    public static function processLocation($location)
    {
        // Try to convert any location (URL or address) to embed
        $embed = self::convertToEmbed($location);
        return $embed ?: $location;
    }

    /**
     * Determine if location should be converted to embed
     *
     * @param string $location
     * @return bool
     */
    public static function shouldConvertToEmbed($location)
    {
        return self::isGoogleMapsLink($location) || self::isAddress($location) || strlen(trim($location)) > 3;
    }
}
