<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Option;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        // Eager-load relationships so Blade doesn't run extra queries in a loop
        $query = Vehicle::with(['brand', 'category', 'agency']);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('brand')) {
            $query->whereHas('brand', function ($q) use ($request) {
                $q->where('name', $request->brand);
            });
        }

        if ($request->filled('fuel_type')) {
            $query->where('fuel_type', $request->fuel_type);
        }

        if ($request->filled('transmission')) {
            $query->where('transmission', $request->transmission);
        }

        if ($request->filled('max_price')) {
            $query->where('daily_price', '<=', $request->max_price);
        }

        $vehicles = $query->get();
        $categories = Category::all();
        $brands = Brand::all();

        return view('catalogue', compact('vehicles', 'categories', 'brands'));
    }

    public function show($id)
    {
        $vehicle = Vehicle::with([
            'brand',
            'category',
            'agency.owner',
            'reviews.user',
        ])->findOrFail($id);
        $options = Option::all();

        return view('vehicle-details', compact('vehicle', 'options'));
    }
}
