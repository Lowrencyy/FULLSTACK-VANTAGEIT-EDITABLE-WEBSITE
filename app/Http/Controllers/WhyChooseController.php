<?php

namespace App\Http\Controllers;

use App\Models\WhyChoose;
use Illuminate\Http\Request;
use Faker\Factory as Faker;

class WhyChooseController extends Controller
{
    // Controller Method to update or create data
    public function update(Request $request)
    {
        // If no data exists in 'WhyChoose', create fake data
        $why = WhyChoose::first();
        if (!$why) {
            // Faker instance to create fake data
            $faker = Faker::create();

            // Create fake data in the 'why_choose' table
            $why = WhyChoose::create([
                'landing_title' => $faker->sentence,
                'landing_subtitle' => $faker->sentence,
                'landing_image' => $faker->imageUrl(800, 400, 'business'),  // Placeholder image URL
                'main_title' => $faker->sentence,
                'main_description' => $faker->paragraph,
                'box1_title' => $faker->word,
                'box2_title' => $faker->word,
                'box3_title' => $faker->word,
                'box4_title' => $faker->word,
            ]);
        }

        // Debugging: Output the content to see if everything is correct
        dd($why); // This will show the created or updated data

        // Return success message
        return redirect()->route('page.why.update')->with('success', 'Content updated successfully');
    }
}
