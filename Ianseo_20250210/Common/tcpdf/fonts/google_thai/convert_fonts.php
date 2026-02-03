<?php
/**
 * Convert Thai Google Fonts to TCPDF format
 */

// Include TCPDF classes
require_once dirname(dirname(__DIR__)) . '/include/tcpdf_static.php';
require_once dirname(dirname(__DIR__)) . '/include/tcpdf_fonts.php';

$fonts_dir = __DIR__;
$output_dir = dirname(__DIR__); // Output to main fonts directory

$fonts = [
    'prompt.ttf' => 'prompt',
    'promptb.ttf' => 'promptb',
    'mitr.ttf' => 'mitr',
    'mitrb.ttf' => 'mitrb',
    'niramit.ttf' => 'niramit',
    'niramitb.ttf' => 'niramitb',
    'pattaya.ttf' => 'pattaya',
];

foreach ($fonts as $ttf_file => $font_name) {
    $ttf_path = $fonts_dir . '/' . $ttf_file;

    if (!file_exists($ttf_path)) {
        echo "Font file not found: $ttf_path\n";
        continue;
    }

    echo "Converting $ttf_file...\n";

    try {
        $fontname = TCPDF_FONTS::addTTFfont(
            $ttf_path,           // TTF font path
            'TrueTypeUnicode',   // Font type
            '',                  // Encoding (empty for Unicode)
            96,                  // Flags (32=subsetting, 96=32+64=subsetting+compression)
            $output_dir . '/'    // Output path
        );

        if ($fontname) {
            echo "Successfully converted: $fontname\n";
        } else {
            echo "Failed to convert: $ttf_file\n";
        }
    } catch (Exception $e) {
        echo "Error converting $ttf_file: " . $e->getMessage() . "\n";
    }
}

echo "\nDone! Fonts are now available in: $output_dir\n";
