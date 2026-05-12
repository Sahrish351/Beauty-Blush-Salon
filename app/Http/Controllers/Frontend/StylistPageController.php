<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Stylist;

class StylistPageController extends Controller
{
    public function index()
    {
        $stylists = Stylist::where('is_active', true)
            ->orderBy('rating', 'desc')
            ->get();

        return view('frontend.stylists', compact('stylists'));
    }

    public function show($id)
    {
        $stylist = Stylist::where('is_active', true)
            ->findOrFail($id);

        return view('frontend.stylist-detail', compact('stylist'));
    }
}