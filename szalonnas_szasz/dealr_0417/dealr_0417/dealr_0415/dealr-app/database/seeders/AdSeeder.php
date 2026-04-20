<?php
// database/seeders/AdSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ad;
use App\Models\AdImage;

class AdSeeder extends Seeder
{
    public function run()
    {
        $ads = [
            // Szabadidő, sport
            [
                'user_id' => 2,
                'category_id' => 1,
                'title' => 'Trek Mountain Bike"',
                'description' => 'Kitűnő állapotú hegyi kerékpár eladó. Shimano váltó, tárcsafékek. Alig használt, garázsban tartva.',
                'price' => 85000,
                'city' => 'Budapest',
                'status' => 'aktiv',
                'images' => ['ad_images/trek.jpg'],
            ],

            // Műszaki cikkek
            [
                'user_id' => 5,
                'category_id' => 2,
                'title' => 'Samsung 55" 4K Smart TV',
                'description' => 'Gyönyörű képminőség, HDR támogatás. Netflix, YouTube beépítve. 2 éves.',
                'price' => 180000,
                'city' => 'Győr',
                'status' => 'aktiv',
                'images' => ['ad_images/samsung1.jpg','ad_images/samsung2.jpg','ad_images/samsung3.jpg'],
            ],

            // Otthon, háztartás
            [
                'user_id' => 4,
                'category_id' => 3,
                'title' => 'Nappali bútor garnitúra',
                'description' => 'Modern design, bézs színű kanapé 3+2 személyes. Tárolóval. Szinte új.',
                'price' => 150000,
                'city' => 'Pécs',
                'status' => 'aktiv',
                'images' => ['ad_images/nappalibutor1.jpg','ad_images/nappalibutor2.jpg'],
            ],
            [
                'user_id' => 2,
                'category_id' => 3,
                'title' => 'Bosch mosogatógép',
                'description' => 'Beépíthető mosogatógép, csendes, energiatakarékos. 3 éves.',
                'price' => 95000,
                'city' => 'Budapest',
                'status' => 'aktiv',
                'images' => ['ad_images/mosogatogep1.jpg','ad_images/mosogatogep2.jpg','ad_images/mosogatogep3.jpg'],
            ],
            [
                'user_id' => 5,
                'category_id' => 3,
                'title' => 'Étkező garnitúra 6 személyes',
                'description' => 'Tölgyfa étkező asztal 6 székkel. Kihúzható, vendégek számára ideális.',
                'price' => 110000,
                'city' => 'Szeged',
                'status' => 'aktiv',
                'images' => ['ad_images/asztal1.jpg','ad_images/asztal2.jpg','ad_images/asztal3.jpg'],
            ],

            // Divat, ruházat
            [
                'user_id' => 3,
                'category_id' => 4,
                'title' => 'Nike Air Max cipő 42-es',
                'description' => 'Eredeti Nike cipő, párszor hordva. Fekete-fehér színben. Dobozzal.',
                'price' => 35000,
                'city' => 'Debrecen',
                'status' => 'aktiv',
                'images' => ['ad_images/airmax.jpg','ad_images/airmax2.jpg','ad_images/airmax3.jpg','ad_images/airmax4.jpg'],
            ],
            [
                'user_id' => 5,
                'category_id' => 4,
                'title' => 'Zara télikabát női M',
                'description' => 'Elegáns télikabát, puha bélés, meleg. Szürke színű, alig viselt.',
                'price' => 18000,
                'city' => 'Győr',
                'status' => 'aktiv',
                'images' => ['ad_images/telikabat1.jpg','ad_images/telikabat2.jpg'],
            ],

            // Járművek
            [
                'user_id' => 3,
                'category_id' => 6,
                'title' => 'Yamaha MT-07 2020',
                'description' => 'Gyönyörű motor, alig futott. Teljes szervizkönyv, garanciával.',
                'price' => 2800000,
                'city' => 'Pécs',
                'status' => 'aktiv',
                'images' => ['ad_images/yamaha.jpg'],
            ],
        ];

        foreach ($ads as $adData) {
            // Kép adatok kivétele
            $images = $adData['images'];
            unset($adData['images']);

            // Hirdetés létrehozása
            $ad = Ad::create([
                'user_id' => $adData['user_id'],
                'category_id' => $adData['category_id'],
                'title' => $adData['title'],
                'description' => $adData['description'],
                'price' => $adData['price'],
                'city' => $adData['city'],
                'status' => $adData['status'],
                'view_count' => rand(5, 150),
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now()->subDays(rand(0, 5)),
            ]);

            // Képek hozzáadása
            foreach ($images as $index => $imagePath) {
                AdImage::create([
                    'ad_id' => $ad->ad_id,
                    'image_path' => $imagePath,
                    'is_main' => $index === 0, // Első kép lesz a fő kép
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
