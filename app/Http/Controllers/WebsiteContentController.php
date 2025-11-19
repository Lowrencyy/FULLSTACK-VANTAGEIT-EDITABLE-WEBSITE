<?php

namespace App\Http\Controllers;

use App\Models\Objective;
use App\Models\Service;
use Illuminate\Http\Request;

class WebsiteContentController extends Controller
{
    public function hero() {
        return view('admin.website.hero');
    }

    public function heroUpdate(Request $request) {}

    public function mission() {
        return view('admin.website.mission');
    }

    public function missionUpdate(Request $request) {}

    public function objectives() {
        $objectives = Objective::all();
        return view('admin.website.objectives', compact('objectives'));
    }

    public function objectiveStore(Request $request) {}
    public function objectiveUpdate(Request $request, $id) {}
    public function objectiveDelete($id) {}

    public function whychoose() {
        return view('admin.website.whychoose');
    }

    public function whychooseUpdate(Request $request) {}

    public function services() {
        $services = Service::all();
        return view('admin.website.services', compact('services'));
    }

    public function serviceStore(Request $request) {}
    public function serviceUpdate(Request $request, $id) {}
    public function serviceDelete($id) {}

    public function footer() {
        return view('admin.website.footer');
    }

    public function footerUpdate(Request $request) {}
}
