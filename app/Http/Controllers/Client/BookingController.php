<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Stylist;
use App\Models\TimeSlot;
use App\Models\Appointment;
use App\Models\Payment;
use App\Mail\AppointmentBooked;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class BookingController extends Controller
{
    // ==========================================
    // STEP 1 - Service Select
    // ==========================================
    public function selectService()
    {
        $categories = ServiceCategory::where('is_active', true)
            ->with(['services' => function ($q) {
                $q->where('is_active', true);
            }])->get();

        $serviceType = request('type', 'at_salon');

        // Agar service already selected hai session mein
        $booking = session('booking', []);

        return view('booking.step1-service', compact('categories', 'serviceType', 'booking'));
    }

    public function postService(Request $request)
    {
        $request->validate([
            'service_id'   => 'required|exists:services,id',
            'service_type' => 'required|in:at_salon,at_home',
        ]);

        $service = Service::findOrFail($request->service_id);

        // Session mein save karo
        session(['booking' => [
            'service_id'   => $service->id,
            'service_name' => $service->name,
            'service_type' => $request->service_type,
            'service_price' => $request->service_type == 'at_salon'
                ? $service->at_salon_price
                : $service->at_home_price,
            'duration'     => $service->duration_minutes,
        ]]);

        return redirect()->route('booking.stylist');
    }

    // ==========================================
    // STEP 2 - Stylist Select
    // ==========================================
    public function selectStylist()
    {
        // Check step 1 complete hai
        if (!session('booking.service_id')) {
            return redirect()->route('booking.service')
                ->with('error', 'Please select a service first!');
        }

        $serviceType = session('booking.service_type');

        $stylists = Stylist::where('is_active', true)
            ->when($serviceType == 'at_home', function ($q) {
                $q->where('available_at_home', true);
            })
            ->when($serviceType == 'at_salon', function ($q) {
                $q->where('available_at_salon', true);
            })
            ->get();

        $booking = session('booking');

        return view('booking.step2-stylist', compact('stylists', 'booking'));
    }

    public function postStylist(Request $request)
    {
        $request->validate([
            'stylist_id' => 'required|exists:stylists,id',
        ]);

        $stylist = Stylist::findOrFail($request->stylist_id);

        $booking = session('booking');
        $booking['stylist_id']   = $stylist->id;
        $booking['stylist_name'] = $stylist->name;
        session(['booking' => $booking]);

        return redirect()->route('booking.timeslot');
    }

    // ==========================================
    // STEP 3 - Time Slot Select
    // ==========================================
    public function selectTimeSlot()
    {
        if (!session('booking.stylist_id')) {
            return redirect()->route('booking.stylist')
                ->with('error', 'Please select a stylist first!');
        }

        $stylistId = session('booking.stylist_id');
        $booking   = session('booking');

        // Available dates (next 30 days)
        $availableDates = TimeSlot::where('stylist_id', $stylistId)
            ->where('is_booked', false)
            ->where('is_active', true)
            ->where('date', '>=', now()->toDateString())
            ->selectRaw('date')
            ->distinct()
            ->orderBy('date')
            ->pluck('date');

        $slots = collect();
        if (request('date')) {
            $slots = TimeSlot::where('stylist_id', $stylistId)
                ->where('date', request('date'))
                ->where('is_active', true)
                ->orderBy('start_time')
                ->get();
        }

        return view('booking.step3-timeslot', compact(
            'availableDates',
            'slots',
            'booking'
        ));
    }

    public function postTimeSlot(Request $request)
    {
        $request->validate([
            'time_slot_id' => 'required|exists:time_slots,id',
        ]);

        $slot = TimeSlot::findOrFail($request->time_slot_id);

        if ($slot->is_booked) {
            return redirect()->back()
                ->with('error', 'This slot is already booked! Please select another.');
        }

        $booking = session('booking');
        $booking['time_slot_id']  = $slot->id;
        $booking['slot_date']     = $slot->date;
        $booking['slot_start']    = $slot->start_time;
        $booking['slot_end']      = $slot->end_time;
        session(['booking' => $booking]);

        return redirect()->route('booking.confirm');
    }

    // ==========================================
    // STEP 4 - Confirmation
    // ==========================================
    public function confirm()
    {
        if (!session('booking.time_slot_id')) {
            return redirect()->route('booking.timeslot')
                ->with('error', 'Please select a time slot first!');
        }

        $booking = session('booking');
        $service = Service::findOrFail($booking['service_id']);
        $stylist = Stylist::findOrFail($booking['stylist_id']);
        $slot    = TimeSlot::findOrFail($booking['time_slot_id']);

        return view('booking.step4-confirm', compact(
            'booking',
            'service',
            'stylist',
            'slot'
        ));
    }

    public function postConfirm(Request $request)
    {
        if (session('booking.service_type') == 'at_home') {
            $request->validate([
                'address' => 'required|string|max:500',
            ]);
            $booking = session('booking');
            $booking['address'] = $request->address;
            $booking['notes']   = $request->notes;
            session(['booking' => $booking]);
        } else {
            $booking = session('booking');
            $booking['notes'] = $request->notes;
            session(['booking' => $booking]);
        }

        return redirect()->route('booking.payment');
    }

    // ==========================================
    // STEP 5 - Payment
    // ==========================================
    public function payment()
    {
        if (!session('booking.service_id')) {
            return redirect()->route('booking.service');
        }

        $booking       = session('booking');
        $stripeKey     = config('services.stripe.key');

        return view('booking.step5-payment', compact('booking', 'stripeKey'));
    }

    public function processPayment(Request $request)
    {
        $request->validate([
            'payment_method_id' => 'required|string',
        ]);

        $booking = session('booking');

        if (!$booking || !isset($booking['service_id'])) {
            return redirect()->route('booking.service')
                ->with('error', 'Booking session expired. Please start again.');
        }

        try {
            Stripe::setApiKey(config('services.stripe.secret'));

            // Rs. 100 ko USD mein convert karo (minimum $0.50 se zyada)
            // 1 USD = ~280 PKR, so $0.50 = ~140 PKR
            // Hum $1 charge karein ge jo Rs. 100 dikhayein ge user ko
            $paymentIntent = PaymentIntent::create([
                'amount'              => 100, // $1.00 in cents
                'currency'            => 'usd',
                'payment_method'      => $request->payment_method_id,
                'confirmation_method' => 'manual',
                'confirm'             => true,
                'return_url'          => route('booking.success'),
            ]);

            if ($paymentIntent->status === 'succeeded') {

                // Slot double-check
                $slot = TimeSlot::findOrFail($booking['time_slot_id']);
                if ($slot->is_booked) {
                    return redirect()->route('booking.timeslot')
                        ->with('error', 'Sorry! This slot was just booked. Please select another.');
                }

                // Appointment banao
                // Appointment banao
                $appointment = Appointment::create([
                    'user_id'          => session('user_id'),
                    'service_id'       => $booking['service_id'],
                    'stylist_id'       => $booking['stylist_id'],
                    'time_slot_id'     => $booking['time_slot_id'],
                    'service_type'     => $booking['service_type'],
                    'status'           => 'pending',
                    'address'          => $booking['address'] ?? null,
                    'notes'            => $booking['notes'] ?? null,
                    'service_price'    => $booking['service_price'],
                    'booking_fee'      => 100,
                    'appointment_date' => \Carbon\Carbon::parse($slot->date->format('Y-m-d') . ' ' . $slot->start_time)->format('Y-m-d H:i:s'),
                ]);

                // Payment record banao - Rs. 100 show karo
                Payment::create([
                    'appointment_id'        => $appointment->id,
                    'user_id'               => session('user_id'),
                    'stripe_payment_id'     => $paymentIntent->id,
                    'stripe_payment_intent' => $paymentIntent->client_secret,
                    'amount'                => 100,
                    'currency'              => 'PKR',
                    'status'                => 'paid',
                    'paid_at'               => now(),
                ]);

                // Slot book karo
                $slot->update(['is_booked' => true]);

                // Booking session clear karo
                session()->forget('booking');

                // Success ke liye appointment id save karo
                session(['last_appointment_id' => $appointment->id]);

                return redirect()->route('booking.success');
            }
        } catch (\Stripe\Exception\CardException $e) {
            return redirect()->back()
                ->with('error', 'Payment failed: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Something went wrong: ' . $e->getMessage());
        }

        return redirect()->back()
            ->with('error', 'Payment could not be processed. Please try again.');
    }

    // ==========================================
    // SUCCESS PAGE
    // ==========================================
    public function success()
    {
        $appointmentId = session('last_appointment_id');

        if (!$appointmentId) {
            return redirect()->route('home');
        }

        $appointment = Appointment::with([
            'service',
            'stylist',
            'timeSlot',
            'payment'
        ])->findOrFail($appointmentId);

        return view('booking.success', compact('appointment'));
    }

    // ==========================================
    // AJAX - Get Slots by Date
    // ==========================================
    public function getSlots($stylistId, $date)
    {
        $slots = TimeSlot::where('stylist_id', $stylistId)
            ->where('date', $date)
            ->where('is_active', true)
            ->orderBy('start_time')
            ->get();

        return response()->json($slots);
    }
}
