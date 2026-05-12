<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;

class ServicePageController extends Controller
{
    public function atSalon()
    {
        $categories = ServiceCategory::where('is_active', true)
            ->with(['services' => function($q) {
                $q->where('is_active', true);
            }])->get();

        $services = Service::where('is_active', true)
            ->with('category');

        if (request('category')) {
            $services = $services->where('category_id', request('category'));
        }

        $services = $services->get();

        $serviceType = 'at_salon';

        return view('frontend.services', compact('categories', 'services', 'serviceType'));
    }

    public function atHome()
    {
        $categories = ServiceCategory::where('is_active', true)
            ->with(['services' => function($q) {
                $q->where('is_active', true);
            }])->get();

        $services = Service::where('is_active', true)
            ->with('category');

        if (request('category')) {
            $services = $services->where('category_id', request('category'));
        }

        $services = $services->get();

        $serviceType = 'at_home';

        return view('frontend.services', compact('categories', 'services', 'serviceType'));
    }

    public function show($slug)
    {
        $service = Service::where('slug', $slug)
            ->where('is_active', true)
            ->with('category')
            ->firstOrFail();

        return view('frontend.service-detail', compact('service'));
    }
}