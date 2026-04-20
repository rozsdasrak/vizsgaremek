<?php
// database/seeders/CategorySeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['category_name' => 'Szabadidő, sport'],
            ['category_name' => 'Műszaki cikkek'],
            ['category_name' => 'Otthon, háztartás'],
            ['category_name' => 'Divat, ruházat'],
            ['category_name' => 'Ingatlan'],
            ['category_name' => 'Járművek'],
            ['category_name' => 'Állás'],
            ['category_name' => 'Szolgáltatások'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert([
                'category_name' => $category['category_name'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
