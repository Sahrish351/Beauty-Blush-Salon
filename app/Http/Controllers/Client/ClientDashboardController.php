<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class ClientDashboardController extends Controller
{
    public function index()
    {
        $userId = session('user_id');

        $upcomingAppointments = Appointment::where('user_id', $userId)
            ->whereIn('status', ['pending', 'approved'])
            ->where('appointment_date', '>=', now())
            ->with(['service', 'stylist'])
            ->orderBy('appointment_date', 'asc')
            ->take(5)
            ->get();

        $pastAppointments = Appointment::where('user_id', $userId)
            ->whereIn('status', ['completed', 'cancelled'])
            ->with(['service', 'stylist'])
            ->orderBy('appointment_date', 'desc')
            ->take(5)
            ->get();

        $totalAppointments = Appointment::where('user_id', $userId)->count();
        $pendingAppointments = Appointment::where('user_id', $userId)
            ->where('status', 'pending')->count();
        $completedAppointments = Appointment::where('user_id', $userId)
            ->where('status', 'completed')->count();

        return view('client.dashboard', compact(
            'upcomingAppointments',
            'pastAppointments',
            'totalAppointments',
            'pendingAppointments',
            'completedAppointments'
        ));
    }
}