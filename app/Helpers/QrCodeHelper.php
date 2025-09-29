<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeHelper
{
    /**
     * Generate and save QR code for registrations
     * 
     * @param string $registrationNumber
     * @return string Path to the QR code image
     */    public static function generateRegistrationQr(string $registrationNumber): string
    {
        $directory = 'public/qrcodes/registrations';
        $filename = $registrationNumber . '.svg';
        $path = $directory . '/' . $filename;

        // Create directory if it doesn't exist
        if (!Storage::exists($directory)) {
            Storage::makeDirectory($directory);
        }

        // Generate and save QR code as SVG (no imagick needed)
        $qrcode = QrCode::format('svg')
            ->size(200)
            ->errorCorrection('H')
            ->margin(1)
            ->generate($registrationNumber);

        Storage::put($path, $qrcode);

        return 'storage/qrcodes/registrations/' . $filename;
    }

    /**
     * Generate and save QR code for form responses
     * 
     * @param string $registrationNumber
     * @return string Path to the QR code image
     */    public static function generateFormResponseQr(string $registrationNumber): string
    {
        $directory = 'public/qrcodes/form-responses';
        $filename = $registrationNumber . '.svg';
        $path = $directory . '/' . $filename;

        // Create directory if it doesn't exist
        if (!Storage::exists($directory)) {
            Storage::makeDirectory($directory);
        }

        // Generate and save QR code as SVG (no imagick needed)
        $qrcode = QrCode::format('svg')
            ->size(200)
            ->errorCorrection('H')
            ->margin(1)
            ->generate($registrationNumber);

        Storage::put($path, $qrcode);

        return 'storage/qrcodes/form-responses/' . $filename;
    }

    /**
     * Generate and save QR code for stand bookings
     * 
     * @param string $bookingNumber
     * @return string Path to the QR code image
     */    public static function generateStandBookingQr(string $bookingNumber): string
    {
        $directory = 'public/qrcodes/stand-bookings';
        $filename = $bookingNumber . '.svg';
        $path = $directory . '/' . $filename;

        // Create directory if it doesn't exist
        if (!Storage::exists($directory)) {
            Storage::makeDirectory($directory);
        }

        // Generate and save QR code as SVG (no imagick needed)
        $qrcode = QrCode::format('svg')
            ->size(200)
            ->errorCorrection('H')
            ->margin(1)
            ->generate($bookingNumber);

        Storage::put($path, $qrcode);

        return 'storage/qrcodes/stand-bookings/' . $filename;
    }
    /**
     * Generate inline QR code data for direct embedding
     * 
     * @param string $data
     * @return string
     */
    public static function generateInlineQr(string $data): string
    {
        // Generate QR code as SVG (no imagick needed)
        // Use a larger size (300) and proper margin (2) for better proportionality in PDF
        return QrCode::format('svg')
            ->size(300)
            ->errorCorrection('H')
            ->margin(2)
            ->generate($data);
    }
    /**
     * Generate base64 encoded PNG QR code for email embedding
     * 
     * @param string $data
     * @return string
     */    public static function generateBase64PngQr(string $data): string
    {
        try {
            // Generate QR code as PNG with proper square dimensions
            $qrCode = QrCode::format('png')
                ->size(300)  // Increased size for better quality
                ->errorCorrection('H')
                ->margin(2)  // Slight increase in margin for better readability
                ->generate($data);

            // Convert to base64
            return 'data:image/png;base64,' . base64_encode($qrCode);
        } catch (\Exception $e) {
            // Fallback to SVG if PNG generation fails (usually due to ImageMagick)
            \Illuminate\Support\Facades\Log::warning('Failed to generate PNG QR code, falling back to SVG: ' . $e->getMessage());
            return self::generateBase64SvgQr($data);
        }
    }

    /**
     * Generate base64 encoded SVG QR code (no ImageMagick needed)
     * 
     * @param string $data
     * @return string
     */
    public static function generateBase64SvgQr(string $data): string
    {
        // Generate QR code as SVG (no imagick needed)
        $qrCode = QrCode::format('svg')
            ->size(300)
            ->errorCorrection('H')
            ->margin(2)
            ->generate($data);

        // Convert to base64
        return 'data:image/svg+xml;base64,' . base64_encode($qrCode);
    }
}
