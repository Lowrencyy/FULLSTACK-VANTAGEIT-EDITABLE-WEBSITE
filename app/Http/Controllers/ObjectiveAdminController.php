<?php

namespace App\Http\Controllers;

use App\Models\Objective;
use Illuminate\Http\Request;

class ObjectiveAdminController extends Controller
{
    // Show objective list page
    public function index()
    {
        $objectives = Objective::orderBy('id', 'DESC')->get();

        return view('pages.objective', compact('objectives'));
    }

    // STORE NEW OBJECTIVE
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3000',
        ]);

        $objective = new Objective();
        $objective->title = $request->title;
        $objective->description = $request->description;

        // Upload Image
        if ($request->hasFile('image')) {
            $file     = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path     = 'objective/'; // public/objective/

            $file->move(public_path($path), $filename);
            $objective->image = $path . $filename;
        }

        $objective->save();

        return back()->with('success', 'Objective created successfully.');
    }

    // UPDATE OBJECTIVE
    public function update(Request $request)
    {
        $request->validate([
            'id'          => 'required|exists:objectives,id',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3000',
        ]);

        $objective = Objective::findOrFail($request->id);

        $objective->title = $request->title;
        $objective->description = $request->description;

        // IMAGE UPDATE
        if ($request->hasFile('image')) {

            // delete old image
            if ($objective->image && file_exists(public_path($objective->image))) {
                unlink(public_path($objective->image));
            }

            // upload new image
            $file     = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path     = 'objective/';

            $file->move(public_path($path), $filename);
            $objective->image = $path . $filename;
        }

        $objective->save();

        return back()->with('success', 'Objective updated successfully.');
    }

    // DELETE OBJECTIVE
    public function destroy(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:objectives,id',
        ]);

        $objective = Objective::findOrFail($request->id);

        // delete image
        if ($objective->image && file_exists(public_path($objective->image))) {
            unlink(public_path($objective->image));
        }

        $objective->delete();

        return back()->with('success', 'Objective deleted successfully.');
    }
}
