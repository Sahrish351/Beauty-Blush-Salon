<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stylist;
use App\Models\TimeSlot;
use Illuminate\Http\Request;

class StylistController extends Controller
{
    // ==========================================
    // STYLISTS
    // ==========================================

    public function index()
    {
        $stylists = Stylist::orderBy('created_at', 'desc')->get();
        return view('admin.stylists.index', compact('stylists'));
    }

    public function create()
    {
        return view('admin.stylists.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:stylists,email',
            'phone'            => 'nullable|string|max:20',
            'bio'              => 'nullable|string',
            'specialization'   => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'photo'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('stylists', 'public');
        }

        Stylist::create([
    'name'               => $request->name,
    'email'              => $request->email,
    'phone'              => $request->phone,
    'bio'                => $request->bio,
    'specialization'     => $request->specialization,
    'experience_years'   => $request->experience_years ?? 0,
    'rating'             => $request->rating ?? 0,  // ← ye add karo
    'photo'              => $photoPath,
    'available_at_home'  => $request->has('available_at_home') ? 1 : 0,
    'available_at_salon' => $request->has('available_at_salon') ? 1 : 0,
    'is_active'          => $request->has('is_active') ? 1 : 0,
]);
        return redirect()->route('admin.stylists')
            ->with('success', 'Stylist added successfully!');
    }

    public function edit($id)
    {
        $stylist = Stylist::findOrFail($id);
        return view('admin.stylists.edit', compact('stylist'));
    }

    public function update(Request $request, $id)
    {
        $stylist = Stylist::findOrFail($id);

        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:stylists,email,' . $id,
            'phone'            => 'nullable|string|max:20',
            'bio'              => 'nullable|string',
            'specialization'   => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'photo'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $photoPath = $stylist->photo;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('stylists', 'public');
        }

        $stylist->update([
    'name'               => $request->name,
    'email'              => $request->email,
    'phone'              => $request->phone,
    'bio'                => $request->bio,
    'specialization'     => $request->specialization,
    'experience_years'   => $request->experience_years ?? 0,
    'rating'             => $request->rating ?? 0,  // ← ye add karo
    'photo'              => $photoPath,
    'available_at_home'  => $request->has('available_at_home') ? 1 : 0,
    'available_at_salon' => $request->has('available_at_salon') ? 1 : 0,
    'is_active'          => $request->has('is_active') ? 1 : 0,
]);

        return redirect()->route('admin.stylists')
            ->with('success', 'Stylist updated successfully!');
    }

    public function destroy($id)
    {
        $stylist = Stylist::findOrFail($id);
        $stylist->delete();
        return redirect()->route('admin.stylists')
            ->with('success', 'Stylist deleted successfully!');
    }

    // ==========================================
    // TIME SLOTS
    // ==========================================

    public function timeSlots()
    {
        $stylists  = Stylist::where('is_active', true)->get();
        $timeSlots = TimeSlot::with('stylist')
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date', 'asc')
            ->orderBy('start_time', 'asc')
            ->get();
        return view('admin.timeslots.index', compact('stylists', 'timeSlots'));
    }

    public function storeTimeSlot(Request $request)
    {
        $request->validate([
            'stylist_id' => 'required|exists:stylists,id',
            'date'       => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time'   => 'required|after:start_time',
        ]);

        // Check if slot already exists
        $exists = TimeSlot::where('stylist_id', $request->stylist_id)
            ->where('date', $request->date)
            ->where('start_time', $request->start_time)
            ->exists();

        if ($exists) {
            return redirect()->route('admin.timeslots')
                ->with('error', 'This time slot already exists!');
        }

        TimeSlot::create([
            'stylist_id' => $request->stylist_id,
            'date'       => $request->date,
            'start_time' => $request->start_time,
            'end_time'   => $request->end_time,
            'is_booked'  => false,
            'is_active'  => true,
        ]);

        return redirect()->route('admin.timeslots')
            ->with('success', 'Time slot added successfully!');
    }

    public function destroyTimeSlot($id)
    {
        $slot = TimeSlot::findOrFail($id);

        if ($slot->is_booked) {
            return redirect()->route('admin.timeslots')
                ->with('error', 'Cannot delete a booked time slot!');
        }

        $slot->delete();
        return redirect()->route('admin.timeslots')
            ->with('success', 'Time slot deleted successfully!');
    }
}