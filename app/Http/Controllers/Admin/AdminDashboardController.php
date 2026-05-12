<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;
use App\Models\Service;
use App\Models\Stylist;
use App\Models\Payment;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalAppointments  = Appointment::count();
        $pendingAppointments  = Appointment::where('status', 'pending')->count();
        $approvedAppointments = Appointment::where('status', 'approved')->count();
        $completedAppointments = Appointment::where('status', 'completed')->count();
        $cancelledAppointments = Appointment::where('status', 'cancelled')->count();
        $totalClients  = User::where('role', 'client')->count();
        $totalServices = Service::count();
        $totalStylists = Stylist::count();
        $totalRevenue  = Payment::where('status', 'paid')->sum('amount');

        $recentAppointments = Appointment::with(['user', 'service', 'stylist'])
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        $recentPayments = Payment::with(['user', 'appointment.service'])
            ->where('status', 'paid')
            ->orderBy('paid_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalAppointments',
            'pendingAppointments',
            'approvedAppointments',
            'completedAppointments',
            'cancelledAppointments',
            'totalClients',
            'totalServices',
            'totalStylists',
            'totalRevenue',
            'recentAppointments',
            'recentPayments'
        ));
    }
}