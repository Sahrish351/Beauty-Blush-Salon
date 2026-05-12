<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['user', 'appointment.service', 'appointment.stylist'])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalRevenue  = Payment::where('status', 'paid')->sum('amount');
        $totalPaid     = Payment::where('status', 'paid')->count();
        $totalPending  = Payment::where('status', 'pending')->count();
        $totalFailed   = Payment::where('status', 'failed')->count();

        return view('admin.payments.index', compact(
            'payments',
            'totalRevenue',
            'totalPaid',
            'totalPending',
            'totalFailed'
        ));
    }

    public function show($id)
    {
        $payment = Payment::with([
            'user',
            'appointment.service',
            'appointment.stylist',
            'appointment.timeSlot'
        ])->findOrFail($id);

        return view('admin.payments.show', compact('payment'));
    }
}