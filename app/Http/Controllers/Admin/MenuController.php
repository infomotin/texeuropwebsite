<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    /**
     * Display a listing of menus.
     */
    public function index()
    {
        $menus = Menu::latest()->paginate(10);
        return view('admin.menus.index', compact('menus'));
    }

    /**
     * Show form to create a new menu.
     */
    public function create()
    {
        return view('admin.menus.create');
    }

    /**
     * Store a newly created menu.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:menus,slug|max:255',
            'location' => 'nullable|string|max:50',
            'items' => 'nullable|string', // JSON string representing menu items tree
        ]);

        $items = json_decode($request->items, true) ?: [];

        Menu::create([
            'name' => $request->name,
            'slug' => Str::slug($request->slug),
            'location' => $request->location,
            'items' => $items,
        ]);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu created successfully.');
    }

    /**
     * Show form to edit the menu.
     */
    public function edit(Menu $menu)
    {
        return view('admin.menus.edit', compact('menu'));
    }

    /**
     * Update the menu.
     */
    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => "required|string|unique:menus,slug,{$menu->id}|max:255",
            'location' => 'nullable|string|max:50',
            'items' => 'nullable|string',
        ]);

        $items = json_decode($request->items, true) ?: [];

        $menu->update([
            'name' => $request->name,
            'slug' => Str::slug($request->slug),
            'location' => $request->location,
            'items' => $items,
        ]);

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu updated successfully.');
    }

    /**
     * Remove the menu.
     */
    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu deleted successfully.');
    }
}
