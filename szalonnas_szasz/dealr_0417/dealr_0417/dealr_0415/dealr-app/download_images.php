<?php
// download_images.php

// Create directories
if (!file_exists('public/images/products')) {
    mkdir('public/images/products', 0777, true);
}

if (!file_exists('storage/app/public/ad_images')) {
    mkdir('storage/app/public/ad_images', 0777, true);
}

// Sample images to download (using picsum.photos for placeholder images)
$images = [
    'bike.jpg' => 'https://picsum.photos/seed/bike/800/600',
    'rowing.jpg' => 'https://picsum.photos/seed/rowing/800/600',
    'treadmill.jpg' => 'https://picsum.photos/seed/treadmill/800/600',
    'iphone.jpg' => 'https://picsum.photos/seed/iphone/800/600',
    'tv.jpg' => 'https://picsum.photos/seed/tv/800/600',
    'macbook.jpg' => 'https://picsum.photos/seed/macbook/800/600',
    'sofa.jpg' => 'https://picsum.photos/seed/sofa/800/600',
    'dishwasher.jpg' => 'https://picsum.photos/seed/dishwasher/800/600',
    'dining.jpg' => 'https://picsum.photos/seed/dining/800/600',
    'shoes.jpg' => 'https://picsum.photos/seed/shoes/800/600',
    'coat.jpg' => 'https://picsum.photos/seed/coat/800/600',
    'shirt.jpg' => 'https://picsum.photos/seed/shirt/800/600',
    'car.jpg' => 'https://picsum.photos/seed/car/800/600',
    'motorcycle.jpg' => 'https://picsum.photos/seed/motorcycle/800/600',
];

echo "Downloading images...\n";

foreach ($images as $filename => $url) {
    $destination = 'storage/app/public/ad_images/' . $filename;

    echo "Downloading $filename... ";

    $imageContent = file_get_contents($url);
    file_put_contents($destination, $imageContent);

    echo "Done!\n";
}

echo "\nAll images downloaded successfully!\n";
