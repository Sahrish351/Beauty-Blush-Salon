<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;

class AppointmentController extends Controller
{
    public function index()
    {
        $userId = session('user_id');

        $upcomingAppointments = Appointment::where('user_id', $userId)
            ->whereIn('status', ['pending', 'approved'])
            ->with(['service', 'stylist', 'timeSlot', 'payment'])
            ->orderBy('appointment_date', 'asc')
            ->get();

        $pastAppointments = Appointment::where('user_id', $userId)
            ->whereIn('status', ['completed', 'cancelled'])
            ->with(['service', 'stylist', 'timeSlot', 'payment'])
            ->orderBy('appointment_date', 'desc')
            ->get();

        return view('client.appointments.index', compact(
            'upcomingAppointments',
            'pastAppointments'
        ));
    }

    public function show($id)
    {
        $appointment = Appointment::where('user_id', session('user_id'))
            ->with(['service', 'stylist', 'timeSlot', 'payment'])
            ->findOrFail($id);

        return view('client.appointments.show', compact('appointment'));
    }

    public function cancel($id)
    {
        $appointment = Appointment::where('user_id', session('user_id'))
            ->findOrFail($id);

        if (!in_array($appointment->status, ['pending', 'approved'])) {
            return redirect()->back()
                ->with('error', 'This appointment cannot be cancelled!');
        }

        $appointment->update(['status' => 'cancelled']);

        // Free up the time slot
        if ($appointment->timeSlot) {
            $appointment->timeSlot->update(['is_booked' => false]);
        }

        return redirect()->back()
            ->with('success', 'Appointment cancelled successfully!');
    }
}