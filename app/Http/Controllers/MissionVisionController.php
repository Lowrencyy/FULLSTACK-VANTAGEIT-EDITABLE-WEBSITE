<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MissionVision;

class MissionVisionController extends Controller
{
    public function index()
    {
        $mv = MissionVision::first();
        return view('pages.mission', compact('mv'));
    }

    public function store(Request $request)
    {
        MissionVision::create($request->all());
        return back()->with('success', 'Mission & Vision Created!');
    }

    public function update(Request $request)
    {
        $mv = MissionVision::firstOrFail();
        $mv->update($request->all());
        return back()->with('success', 'Mission & Vision Updated!');
    }
}
