<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceCategory;
use Illuminate\Support\Str;

class ServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
       $categories = [
    [
        'name'        => 'Hair Services',
        'slug'        => 'hair-services',
        'description' => 'Professional hair styling, cutting and coloring',
        'icon'        => 'fas fa-cut',        // Scissors icon
        'is_active'   => true,
    ],
    [
        'name'        => 'Makeup Services',
        'slug'        => 'makeup-services',
        'description' => 'Professional makeup for all occasions',
        'icon'        => 'fas fa-magic',      // Magic wand - makeup
        'is_active'   => true,
    ],
    [
        'name'        => 'Skin Care',
        'slug'        => 'skin-care',
        'description' => 'Facial and skin treatment services',
        'icon'        => 'fas fa-seedling',   // Seedling - natural/skin
        'is_active'   => true,
    ],
    [
        'name'        => 'Nail Services',
        'slug'        => 'nail-services',
        'description' => 'Manicure, pedicure and nail art',
        'icon'        => 'fas fa-hand-peace', // Hand icon - nails
        'is_active'   => true,
    ],
    [
        'name'        => 'Bridal Packages',
        'slug'        => 'bridal-packages',
        'description' => 'Complete bridal beauty packages',
        'icon'        => 'fas fa-ring',       // Ring - bridal
        'is_active'   => true,
    ],
    [
        'name'        => 'Mehndi',
        'slug'        => 'mehndi',
        'description' => 'Bridal and party mehndi designs',
        'icon'        => 'fas fa-hands',      // Hands - mehndi
        'is_active'   => true,
    ],
    [
        'name'        => 'Waxing Services',
        'slug'        => 'waxing-services',
        'description' => 'Full body waxing and threading',
        'icon'        => 'fas fa-feather',    // Feather - soft/waxing
        'is_active'   => true,
    ],
    [
        'name'        => 'Eye Services',
        'slug'        => 'eye-services',
        'description' => 'Eyebrow threading, tinting and lash services',
        'icon'        => 'fas fa-eye',        // Eye icon
        'is_active'   => true,
    ],
];

        foreach ($categories as $category) {
            ServiceCategory::create($category);
        }
    }
}