<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageEditorController extends Controller
{
    public function banner() {
        return view('pages.banner');
    }

    public function missionVision() {
        return view('pages.mission');
    }

    public function objective() {
        return view('pages.objective');
    }

    public function whyChoose() {
        return view('pages.why');
    }

    public function services() {
        return view('pages.services');
    }

    public function contact() {
        return view('pages.contact');
    }

    public function footer() {
        return view('pages.footer');
    }
}
