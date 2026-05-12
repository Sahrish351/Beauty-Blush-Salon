<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Stylist;

class StylistSeeder extends Seeder
{
    public function run(): void
    {
        $stylists = [
            [
                'name'               => 'Ayesha Khan',
                'email'              => 'ayesha@beautyblush.com',
                'phone'              => '03001234561',
                'bio'                => 'Expert in bridal makeup and hair styling with 8+ years experience. Specialized in creating stunning bridal looks.',
                'specialization'     => 'Bridal Makeup, Hair Styling',
                'experience_years'   => 8,
                'rating'             => 4.9,
                'available_at_home'  => true,
                'available_at_salon' => true,
                'is_active'          => true,
            ],
            [
                'name'               => 'Amna Raza',
                'email'              => 'amna@beautyblush.com',
                'phone'              => '03001234562',
                'bio'                => 'Specialist in hair coloring and treatments with over 10 years of experience.',
                'specialization'     => 'Hair Coloring, Hair Treatment',
                'experience_years'   => 10,
                'rating'             => 4.8,
                'available_at_home'  => true,
                'available_at_salon' => true,
                'is_active'          => true,
            ],
            [
                'name'               => 'Samiya Malik',
                'email'              => 'samiya@beautyblush.com',
                'phone'              => '03001234563',
                'bio'                => 'Professional makeup artist with expertise in all makeup styles and skin care.',
                'specialization'     => 'Makeup, Skin Care',
                'experience_years'   => 6,
                'rating'             => 4.7,
                'available_at_home'  => true,
                'available_at_salon' => true,
                'is_active'          => true,
            ],
            [
                'name'               => 'Sahrish Iqbal',
                'email'              => 'sahrish@beautyblush.com',
                'phone'              => '03001234564',
                'bio'                => 'Nail art specialist with creative designs and 5 years experience.',
                'specialization'     => 'Nail Art, Manicure, Pedicure',
                'experience_years'   => 5,
                'rating'             => 4.6,
                'available_at_home'  => true,
                'available_at_salon' => true,
                'is_active'          => true,
            ],
            [
                'name'               => 'Mahnoor Asim',
                'email'              => 'mahnoor@beautyblush.com',
                'phone'              => '03001234565',
                'bio'                => 'Expert in mehndi and bridal packages with 7 years of experience.',
                'specialization'     => 'Mehndi, Bridal Packages',
                'experience_years'   => 7,
                'rating'             => 4.8,
                'available_at_home'  => true,
                'available_at_salon' => true,
                'is_active'          => true,
            ],
            [
                'name'               => 'Kashf Arif',
                'email'              => 'kashf@beautyblush.com',
                'phone'              => '03001234566',
                'bio'                => 'Skincare and facial specialist with expertise in advanced treatments.',
                'specialization'     => 'Skin Care, Facial, Bleach',
                'experience_years'   => 6,
                'rating'             => 4.7,
                'available_at_home'  => true,
                'available_at_salon' => true,
                'is_active'          => true,
            ],
            [
                'name'               => 'Anaya Tariq',
                'email'              => 'anaya@beautyblush.com',
                'phone'              => '03001234567',
                'bio'                => 'Waxing and threading specialist with 4 years experience.',
                'specialization'     => 'Waxing, Threading, Eye Services',
                'experience_years'   => 4,
                'rating'             => 4.5,
                'available_at_home'  => true,
                'available_at_salon' => true,
                'is_active'          => true,
            ],
            [
                'name'               => 'Ammara Saeed',
                'email'              => 'ammara@beautyblush.com',
                'phone'              => '03001234568',
                'bio'                => 'Hair styling and makeup expert with 5 years experience.',
                'specialization'     => 'Hair Styling, Makeup',
                'experience_years'   => 5,
                'rating'             => 4.6,
                'available_at_home'  => true,
                'available_at_salon' => true,
                'is_active'          => true,
            ],
            [
                'name'               => 'Nida Sheikh',
                'email'              => 'nida@beautyblush.com',
                'phone'              => '03001234569',
                'bio'                => 'Bridal specialist and mehndi artist with 9 years experience.',
                'specialization'     => 'Bridal Makeup, Mehndi, Hair',
                'experience_years'   => 9,
                'rating'             => 4.9,
                'available_at_home'  => true,
                'available_at_salon' => true,
                'is_active'          => true,
            ],
        ];

        foreach ($stylists as $stylist) {
            Stylist::create($stylist);
        }
    }
}