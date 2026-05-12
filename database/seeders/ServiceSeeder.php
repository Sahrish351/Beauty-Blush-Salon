<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\ServiceCategory;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        // Hair Services
        $hair = ServiceCategory::where('slug', 'hair-services')->first();
        if ($hair) {
            $services = [
                ['name' => 'Hair Cut & Style', 'at_salon_price' => 1500, 'at_home_price' => 2000, 'duration_minutes' => 60, 'description' => 'Professional haircut with styling'],
                ['name' => 'Hair Color', 'at_salon_price' => 3000, 'at_home_price' => 4000, 'duration_minutes' => 120, 'description' => 'Full hair coloring service'],
                ['name' => 'Hair Treatment', 'at_salon_price' => 2500, 'at_home_price' => 3500, 'duration_minutes' => 90, 'description' => 'Deep conditioning hair treatment'],
                ['name' => 'Bridal Hair Styling', 'at_salon_price' => 5000, 'at_home_price' => 7000, 'duration_minutes' => 120, 'description' => 'Complete bridal hair styling'],
                ['name' => 'Hair Smoothening', 'at_salon_price' => 8000, 'at_home_price' => 10000, 'duration_minutes' => 180, 'description' => 'Keratin hair smoothening treatment'],
            ];
            foreach ($services as $s) {
                Service::create([
                    'category_id'      => $hair->id,
                    'name'             => $s['name'],
                    'slug'             => \Illuminate\Support\Str::slug($s['name']) . '-' . time() . rand(1,99),
                    'description'      => $s['description'],
                    'at_salon_price'   => $s['at_salon_price'],
                    'at_home_price'    => $s['at_home_price'],
                    'duration_minutes' => $s['duration_minutes'],
                    'is_active'        => true,
                ]);
            }
        }

        // Makeup Services
        $makeup = ServiceCategory::where('slug', 'makeup-services')->first();
        if ($makeup) {
            $services = [
                ['name' => 'Party Makeup', 'at_salon_price' => 3000, 'at_home_price' => 4000, 'duration_minutes' => 60, 'description' => 'Glamorous party makeup'],
                ['name' => 'Bridal Makeup', 'at_salon_price' => 8000, 'at_home_price' => 10000, 'duration_minutes' => 120, 'description' => 'Complete bridal makeup'],
                ['name' => 'Engagement Makeup', 'at_salon_price' => 5000, 'at_home_price' => 7000, 'duration_minutes' => 90, 'description' => 'Beautiful engagement makeup'],
                ['name' => 'Simple Makeup', 'at_salon_price' => 1500, 'at_home_price' => 2000, 'duration_minutes' => 45, 'description' => 'Natural everyday makeup'],
            ];
            foreach ($services as $s) {
                Service::create([
                    'category_id'      => $makeup->id,
                    'name'             => $s['name'],
                    'slug'             => \Illuminate\Support\Str::slug($s['name']) . '-' . time() . rand(1,99),
                    'description'      => $s['description'],
                    'at_salon_price'   => $s['at_salon_price'],
                    'at_home_price'    => $s['at_home_price'],
                    'duration_minutes' => $s['duration_minutes'],
                    'is_active'        => true,
                ]);
            }
        }

        // Skin Care
        $skin = ServiceCategory::where('slug', 'skin-care')->first();
        if ($skin) {
            $services = [
                ['name' => 'Basic Facial', 'at_salon_price' => 1500, 'at_home_price' => 2000, 'duration_minutes' => 60, 'description' => 'Deep cleansing facial'],
                ['name' => 'Gold Facial', 'at_salon_price' => 3000, 'at_home_price' => 4000, 'duration_minutes' => 75, 'description' => 'Luxury gold facial treatment'],
                ['name' => 'Whitening Facial', 'at_salon_price' => 2500, 'at_home_price' => 3500, 'duration_minutes' => 60, 'description' => 'Skin brightening facial'],
            ];
            foreach ($services as $s) {
                Service::create([
                    'category_id'      => $skin->id,
                    'name'             => $s['name'],
                    'slug'             => \Illuminate\Support\Str::slug($s['name']) . '-' . time() . rand(1,99),
                    'description'      => $s['description'],
                    'at_salon_price'   => $s['at_salon_price'],
                    'at_home_price'    => $s['at_home_price'],
                    'duration_minutes' => $s['duration_minutes'],
                    'is_active'        => true,
                ]);
            }
        }

        // Nail Services
        $nail = ServiceCategory::where('slug', 'nail-services')->first();
        if ($nail) {
            $services = [
                ['name' => 'Manicure', 'at_salon_price' => 800, 'at_home_price' => 1200, 'duration_minutes' => 45, 'description' => 'Complete manicure service'],
                ['name' => 'Pedicure', 'at_salon_price' => 1000, 'at_home_price' => 1500, 'duration_minutes' => 60, 'description' => 'Complete pedicure service'],
                ['name' => 'Nail Art', 'at_salon_price' => 1500, 'at_home_price' => 2000, 'duration_minutes' => 60, 'description' => 'Creative nail art designs'],
                ['name' => 'Gel Nails', 'at_salon_price' => 2000, 'at_home_price' => 2500, 'duration_minutes' => 75, 'description' => 'Long lasting gel nail extensions'],
            ];
            foreach ($services as $s) {
                Service::create([
                    'category_id'      => $nail->id,
                    'name'             => $s['name'],
                    'slug'             => \Illuminate\Support\Str::slug($s['name']) . '-' . time() . rand(1,99),
                    'description'      => $s['description'],
                    'at_salon_price'   => $s['at_salon_price'],
                    'at_home_price'    => $s['at_home_price'],
                    'duration_minutes' => $s['duration_minutes'],
                    'is_active'        => true,
                ]);
            }
        }

        // Bridal Packages
        $bridal = ServiceCategory::where('slug', 'bridal-packages')->first();
        if ($bridal) {
            $services = [
                ['name' => 'Basic Bridal Package', 'at_salon_price' => 15000, 'at_home_price' => 20000, 'duration_minutes' => 240, 'description' => 'Makeup + Hair + Mehndi'],
                ['name' => 'Premium Bridal Package', 'at_salon_price' => 25000, 'at_home_price' => 35000, 'duration_minutes' => 300, 'description' => 'Complete bridal grooming package'],
                ['name' => 'Barat Package', 'at_salon_price' => 12000, 'at_home_price' => 18000, 'duration_minutes' => 180, 'description' => 'Special barat day package'],
                ['name' => 'Nikkah Package', 'description' => 'Simple elegant nikkah day package', 'salon_price' => 6000, 'home_price'  => 9000, 'duration'    => 120,],
            ];
            foreach ($services as $s) {
                Service::create([
                    'category_id'      => $bridal->id,
                    'name'             => $s['name'],
                    'slug'             => \Illuminate\Support\Str::slug($s['name']) . '-' . time() . rand(1,99),
                    'description'      => $s['description'],
                    'at_salon_price'   => $s['at_salon_price'],
                    'at_home_price'    => $s['at_home_price'],
                    'duration_minutes' => $s['duration_minutes'],
                    'is_active'        => true,
                ]);
            }
        }

        // Mehndi
        $mehndi = ServiceCategory::where('slug', 'mehndi')->first();
        if ($mehndi) {
            $services = [
                ['name' => 'Bridal Mehndi', 'at_salon_price' => 5000, 'at_home_price' => 7000, 'duration_minutes' => 180, 'description' => 'Full bridal mehndi design'],
                ['name' => 'Party Mehndi', 'at_salon_price' => 1500, 'at_home_price' => 2000, 'duration_minutes' => 60, 'description' => 'Beautiful party mehndi'],
                ['name' => 'Simple Mehndi', 'at_salon_price' => 800, 'at_home_price' => 1200, 'duration_minutes' => 30, 'description' => 'Simple everyday mehndi'],
            ];
            foreach ($services as $s) {
                Service::create([
                    'category_id'      => $mehndi->id,
                    'name'             => $s['name'],
                    'slug'             => \Illuminate\Support\Str::slug($s['name']) . '-' . time() . rand(1,99),
                    'description'      => $s['description'],
                    'at_salon_price'   => $s['at_salon_price'],
                    'at_home_price'    => $s['at_home_price'],
                    'duration_minutes' => $s['duration_minutes'],
                    'is_active'        => true,
                ]);
            }
        }
    }
}