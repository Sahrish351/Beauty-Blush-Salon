<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    // ==========================================
    // SERVICES
    // ==========================================

    public function index()
    {
        $services   = Service::with('category')->orderBy('created_at', 'desc')->get();
        $categories = ServiceCategory::where('is_active', true)->get();
        return view('admin.services.index', compact('services', 'categories'));
    }

    public function create()
    {
        $categories = ServiceCategory::where('is_active', true)->get();
        return view('admin.services.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'      => 'required|exists:service_categories,id',
            'name'             => 'required|string|max:255',
            'description'      => 'nullable|string',
            'at_salon_price'   => 'required|numeric|min:0',
            'at_home_price'    => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:15',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('services', 'public');
        }

        Service::create([
            'category_id'      => $request->category_id,
            'name'             => $request->name,
            'slug'             => Str::slug($request->name) . '-' . time(),
            'description'      => $request->description,
            'at_salon_price'   => $request->at_salon_price,
            'at_home_price'    => $request->at_home_price,
            'duration_minutes' => $request->duration_minutes,
            'image'            => $imagePath,
            'is_active'        => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('admin.services')
            ->with('success', 'Service added successfully!');
    }

    public function edit($id)
    {
        $service    = Service::findOrFail($id);
        $categories = ServiceCategory::where('is_active', true)->get();
        return view('admin.services.edit', compact('service', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'category_id'      => 'required|exists:service_categories,id',
            'name'             => 'required|string|max:255',
            'description'      => 'nullable|string',
            'at_salon_price'   => 'required|numeric|min:0',
            'at_home_price'    => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:15',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = $service->image;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('services', 'public');
        }

        $service->update([
            'category_id'      => $request->category_id,
            'name'             => $request->name,
            'slug'             => Str::slug($request->name) . '-' . $service->id,
            'description'      => $request->description,
            'at_salon_price'   => $request->at_salon_price,
            'at_home_price'    => $request->at_home_price,
            'duration_minutes' => $request->duration_minutes,
            'image'            => $imagePath,
            'is_active'        => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('admin.services')
            ->with('success', 'Service updated successfully!');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();
        return redirect()->route('admin.services')
            ->with('success', 'Service deleted successfully!');
    }

    // ==========================================
    // CATEGORIES
    // ==========================================

    public function categories()
    {
        $categories = ServiceCategory::withCount('services')
            ->orderBy('created_at', 'desc')->get();
        return view('admin.services.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon'        => 'nullable|string|max:100',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('categories', 'public');
        }

        ServiceCategory::create([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name) . '-' . time(),
            'description' => $request->description,
            'icon'        => $request->icon,
            'image'       => $imagePath,
            'is_active'   => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('admin.categories')
            ->with('success', 'Category added successfully!');
    }

    public function updateCategory(Request $request, $id)
    {
        $category = ServiceCategory::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon'        => 'nullable|string|max:100',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = $category->image;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('categories', 'public');
        }

        $category->update([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name) . '-' . $category->id,
            'description' => $request->description,
            'icon'        => $request->icon,
            'image'       => $imagePath,
            'is_active'   => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('admin.categories')
            ->with('success', 'Category updated successfully!');
    }

    public function destroyCategory($id)
    {
        $category = ServiceCategory::findOrFail($id);
        $category->delete();
        return redirect()->route('admin.categories')
            ->with('success', 'Category deleted successfully!');
    }
}