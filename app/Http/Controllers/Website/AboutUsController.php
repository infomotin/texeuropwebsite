<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\FactoryTour;

class AboutUsController extends Controller
{
    public function aboutUs()
    {
        $about = About::where('status', 'active')->latest()->first();
        return view('site.aboutUs.about', compact('about'));
    }

    public function factoryTour()
    {
        $factoryTour = FactoryTour::where('status', 'active')->latest()->first();
        return view('site.aboutUs.factoryTour', compact('factoryTour'));
    }
}
