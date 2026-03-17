<?php
// get_all_images.php
header('Content-Type: application/json');

$dir = __DIR__ . '/uploads';

if (!is_dir($dir)) {
    echo json_encode([
        'success' => false,
        'images'  => [],
        'error'   => 'Uploads directory not found'
    ]);
    exit;
}

// read all image files
$files = glob($dir . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);

$images = [];

foreach ($files as $file) {
    $basename = basename($file);                              // e.g. myimage.png
    $nameWithoutExt = pathinfo($basename, PATHINFO_FILENAME); // e.g. myimage
    $images[] = [
        'name' => $nameWithoutExt,
        'path' => 'uploads/' . $basename
    ];
}

// sort newest first
usort($images, function ($a, $b) use ($dir) {
    return filemtime($dir . '/' . basename($b['path']))
         <=> filemtime($dir . '/' . basename($a['path']));
});

// keep only latest 6
$images = array_slice($images, 0, 6);

echo json_encode([
    'success' => true,
    'images'  => $images
]);
