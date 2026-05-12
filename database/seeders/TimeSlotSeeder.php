<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TimeSlot;
use App\Models\Stylist;
use Carbon\Carbon;

class TimeSlotSeeder extends Seeder
{
    public function run(): void
    {
        $stylists = Stylist::all();

        // Agle 30 days ke slots banao
        for ($day = 0; $day < 30; $day++) {
            $date = Carbon::today()->addDays($day);

            // Sunday skip karo
            if ($date->dayOfWeek === Carbon::SUNDAY) {
                continue;
            }

            foreach ($stylists as $stylist) {
                // Time slots - 9 AM to 6 PM
                $timeSlots = [
                    ['start' => '09:00:00', 'end' => '10:00:00'],
                    ['start' => '10:00:00', 'end' => '11:00:00'],
                    ['start' => '11:00:00', 'end' => '12:00:00'],
                    ['start' => '12:00:00', 'end' => '13:00:00'],
                    ['start' => '14:00:00', 'end' => '15:00:00'],
                    ['start' => '15:00:00', 'end' => '16:00:00'],
                    ['start' => '16:00:00', 'end' => '17:00:00'],
                    ['start' => '17:00:00', 'end' => '18:00:00'],
                ];

                foreach ($timeSlots as $slot) {
                    TimeSlot::create([
                        'stylist_id' => $stylist->id,
                        'date'       => $date->format('Y-m-d'),
                        'start_time' => $slot['start'],
                        'end_time'   => $slot['end'],
                        'is_booked'  => false,
                        'is_active'  => true,
                    ]);
                }
            }
        }
    }
}