<?php

$images = [
    'hero-bg.jpg' => 'https://images.unsplash.com/photo-1585747860715-2ba37e788b70?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2074&q=80',
    'style1.jpg' => 'https://images.unsplash.com/photo-1622286342621-4bd786c2447c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80',
    'style2.jpg' => 'https://images.unsplash.com/photo-1605497788044-5a32c7078486?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1374&q=80',
    'style3.jpg' => 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1374&q=80'
];

if (!file_exists('public/images')) {
    mkdir('public/images', 0777, true);
}

foreach ($images as $filename => $url) {
    $destination = 'public/images/' . $filename;
    if (!file_exists($destination)) {
        echo "Downloading {$filename}...\n";
        $image = file_get_contents($url);
        if ($image !== false) {
            file_put_contents($destination, $image);
            echo "Successfully downloaded {$filename}\n";
        } else {
            echo "Failed to download {$filename}\n";
        }
    } else {
        echo "{$filename} already exists, skipping...\n";
    }
}

echo "Done!\n"; 