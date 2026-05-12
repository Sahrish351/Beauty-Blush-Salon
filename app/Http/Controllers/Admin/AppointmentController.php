<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Mail\AppointmentApproved;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AppointmentController extends Controller
{
    public function index()
    {
        $status = request('status', 'all');

        $query = Appointment::with(['user', 'service', 'stylist', 'timeSlot', 'payment'])
            ->orderBy('created_at', 'desc');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $appointments      = $query->get();
        $pendingCount      = Appointment::where('status', 'pending')->count();
        $approvedCount     = Appointment::where('status', 'approved')->count();
        $completedCount    = Appointment::where('status', 'completed')->count();
        $cancelledCount    = Appointment::where('status', 'cancelled')->count();

        return view('admin.appointments.index', compact(
            'appointments',
            'status',
            'pendingCount',
            'approvedCount',
            'completedCount',
            'cancelledCount'
        ));
    }

    public function show($id)
    {
        $appointment = Appointment::with([
            'user', 'service', 'stylist', 'timeSlot', 'payment'
        ])->findOrFail($id);

        return view('admin.appointments.show', compact('appointment'));
    }

    public function approve($id)
    {
        $appointment = Appointment::with(['user', 'service', 'payment'])->findOrFail($id);

        if ($appointment->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Only pending appointments can be approved!');
        }

        if (!$appointment->payment || $appointment->payment->status !== 'paid') {
            return redirect()->back()
                ->with('error', 'Payment not verified! Cannot approve this appointment.');
        }

        $appointment->update(['status' => 'approved']);

        // Email send karo client ko
        try {
            Mail::to($appointment->user->email)
                ->send(new AppointmentApproved($appointment));
        } catch (\Exception $e) {
            // Email fail ho to bhi approve ho jaye
        }

        return redirect()->back()
            ->with('success', 'Appointment approved successfully! Client has been notified.');
    }

    public function complete($id)
    {
        $appointment = Appointment::findOrFail($id);

        if ($appointment->status !== 'approved') {
            return redirect()->back()
                ->with('error', 'Only approved appointments can be marked as completed!');
        }

        $appointment->update(['status' => 'completed']);

        return redirect()->back()
            ->with('success', 'Appointment marked as completed!');
    }

    public function cancel($id)
    {
        $appointment = Appointment::findOrFail($id);

        if ($appointment->status === 'completed') {
            return redirect()->back()
                ->with('error', 'Completed appointments cannot be cancelled!');
        }

        $appointment->update(['status' => 'cancelled']);

        return redirect()->back()
            ->with('success', 'Appointment cancelled successfully!');
    }
}