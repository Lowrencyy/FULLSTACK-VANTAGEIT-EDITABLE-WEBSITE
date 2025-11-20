<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WhyChoose;
use Faker\Factory as Faker;

class WhyChooseSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();
        
        // Create fake entry in the why_choose table
        WhyChoose::create([
            'landing_title' => $faker->sentence,
            'landing_subtitle' => $faker->sentence,
            'landing_image' => $faker->imageUrl(800, 400, 'business'),
            'main_title' => $faker->sentence,
            'main_description' => $faker->paragraph,
            'box1_title' => $faker->word,
            'box2_title' => $faker->word,
            'box3_title' => $faker->word,
            'box4_title' => $faker->word,
        ]);
    }
}
