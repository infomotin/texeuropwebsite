<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        return view('admin.about.companyOverview.index');
    }
    public function create()
    {
        return view('admin.about.companyOverview.form');
    }
    // public function store(Request $request)
    // {
    //     return view('admin.about.store');
    // }
    // public function edit($id)
    // {
    //     return view('admin.about.edit');
    // }
    // public function update(Request $request, $id)
    // {
    //     return view('admin.about.update');
    // }
    // public function destroy($id)
    // {
    //     return view('admin.about.destroy');
    // }
}
