<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Settings
    |--------------------------------------------------------------------------
    |
    | Set some default values. It is possible to add all defines that can be set
    | in dompdf_config.inc.php. You can also override the entire config file.
    |
    */
    'show_warnings' => true,   // Throw an Exception on warnings from dompdf

    'public_path' => public_path(),  // public_path - base path for public URLs

    /*
     * Dejavu Sans font is missing certain characters like € symbol
     * This is a quick fix
     */
    'font_dir' => storage_path('fonts/'), // Directory where to store fonts
    'font_cache' => storage_path('fonts/'), // Directory where to cache fonts
    'temp_dir' => sys_get_temp_dir(),      // Directory for temporary files    'chroot'  => realpath(base_path()),    // Chroot for image handling    'enable_font_subsetting' => false,     // Reduce file size by only including used characters
    'pdf_backend' => 'CPDF',               // Force CPDF backend (doesn't require ImageMagick)
    'default_media_type' => 'screen',      // Use screen (default) or print (optimized for printing)
    'default_paper_size' => 'a4',          // A4 is a good default for invoices 
    'default_paper_orientation' => 'portrait', // Force portrait untuk invoice
    'default_font' => 'sans-serif',        // Default font to use
    'font_height_ratio' => 0.9,            // Kompres sedikit jarak antar baris
    'dpi' => 120,                          // Kurangi DPI untuk file lebih kecil

    // Improve image handling
    'isRemoteEnabled' => true,
    'isPhpEnabled' => true,

    // Better for production
    'isHtml5ParserEnabled' => true,

    // Better image quality
    'dpi' => 150,
    'enable_php' => false,                 // Enable PHP execution - only enable if needed and trusted
    'enable_javascript' => false,          // Enable JavaScript execution - only enable if needed
    'enable_remote' => true,               // Enable fetching external resources like images

    // Extra fonts for better compatibility
    'custom_font_dir' => base_path('resources/fonts/'),
    'custom_font_data' => [
        'opensans' => [
            'R'  => 'OpenSans-Regular.ttf',    // Regular font
            'B'  => 'OpenSans-Bold.ttf',       // Bold font
            'I'  => 'OpenSans-Italic.ttf',     // Italic font
            'BI' => 'OpenSans-BoldItalic.ttf', // Bold-Italic font
        ],
        'roboto' => [
            'R'  => 'Roboto-Regular.ttf',
            'B'  => 'Roboto-Bold.ttf',
        ],
    ],

    // Needed for proper unicode support
    'isFontSubsettingEnabled' => true,
    'defaultFont' => 'sans-serif',
];
