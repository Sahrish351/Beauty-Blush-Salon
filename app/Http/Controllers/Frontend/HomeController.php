<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Stylist;

class HomeController extends Controller
{
    public function index()
    {
        $categories = ServiceCategory::where('is_active', true)
            ->withCount('activeServices')
            ->get();

        // Sirf 3 top stylists home page par
        $topStylists = Stylist::where('is_active', true)
            ->orderBy('rating', 'desc')
            ->take(3)
            ->get();

        // Sari services with categories
        $allServices = Service::where('is_active', true)
            ->with('category')
            ->get();

        // Pehli category ki services default dikhayi jayengi
        $firstCategory = $categories->first();
        $featuredServices = $allServices->where(
            'category_id',
            $firstCategory ? $firstCategory->id : null
        );

        return view('frontend.home', compact(
            'categories',
            'topStylists',
            'allServices',
            'featuredServices',
            'firstCategory'
        ));
    }

    public function gallery()
    {
        return view('frontend.gallery');
    }

    public function about()
    {
        return view('frontend.about');
    }

    public function contact()
    {
        return view('frontend.contact');
    }
}