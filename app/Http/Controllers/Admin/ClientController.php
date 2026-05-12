<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Appointment;

class ClientController extends Controller
{
    public function index()
    {
        $clients = User::where('role', 'client')
            ->withCount('appointments')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.clients.index', compact('clients'));
    }

    public function show($id)
    {
        $client = User::where('role', 'client')->findOrFail($id);

        $appointments = Appointment::where('user_id', $id)
            ->with(['service', 'stylist', 'payment'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.clients.show', compact('client', 'appointments'));
    }
}