<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\About;

class AboutUsController extends Controller
{
    public function aboutUs()
    {
        $about = About::where('status', 'active')->latest()->first();
        return view('site.aboutUs.about', compact('about'));
    }

    public function factoryTour()
    {
        return view('site.aboutUs.factoryTour');
    }
}
