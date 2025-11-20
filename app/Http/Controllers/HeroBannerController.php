<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HeroBanner;
use Illuminate\Support\Facades\Storage; // Use the Storage facade

class HeroBannerController extends Controller
{
    // Index Method: Fetch and Display the First Banner
    public function index()
    {
        // Fetch the first banner from the database
        $banner = HeroBanner::first();

        // Pass the banner data to the view (make sure the correct view is used)
        return view('pages.banner', compact('banner')); // Change 'pages.banner' to the appropriate view name
    }

    // Store Method: To Create a New Banner
    public function store(Request $request)
    {
        // Validate incoming data
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'motto' => 'nullable|string|max:255',
        ]);

        // Handle image upload using Laravel's storage system
        if ($request->hasFile('image')) {
            // Store image in 'public/banners' directory
            $filename = time() . '_' . $request->file('image')->getClientOriginalName();
            $path = $request->file('image')->storeAs('public/banners', $filename);

            // Save the relative path to the database
            $data['image'] = 'storage/banners/' . $filename; 
        }

        // Create new banner entry in the database
        HeroBanner::create($data);

        // Redirect back with a success message
        return back()->with('success', 'Banner Created Successfully!');
    }

    // Update Method: To Update Existing Banner
    public function update(Request $request)
    {
        // Fetch the existing banner (or fail if not found)
        $banner = HeroBanner::firstOrFail();

        // Validate incoming data
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'motto' => 'nullable|string|max:255',
        ]);

        // Handle image upload (optional, only if a new image is uploaded)
        if ($request->hasFile('image')) {
            // Auto-delete old image from storage if it exists
            if ($banner->image && Storage::exists('public/' . $banner->image)) {
                Storage::delete('public/' . $banner->image);
            }

            // Upload new image
            $filename = time() . '_' . $request->file('image')->getClientOriginalName();
            $path = $request->file('image')->storeAs('public/banners', $filename);

            // Save the relative path to the database
            $data['image'] = 'storage/banners/' . $filename;
        }

        // Update the banner in the database
        $banner->update($data);

        // Redirect back with a success message
        return back()->with('success', 'Banner Updated Successfully!');
    }
}
