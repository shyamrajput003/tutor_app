<?php
// database/seeders/TestimonialSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    public function run()
    {
        $testimonials = [
            [
                'name' => 'Mitchel Watson',
                'designation' => 'UI/UX Designer',
                'feedback' => 'Explore a diverse selection of courses all in one platform, designed to cater to various learning needs and interests, making education more accessible and convenient.',
                'rating' => 5,
                'is_featured' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Sarah Johnson',
                'designation' => 'Web Developer',
                'feedback' => 'The platform is amazing! I found exactly what I needed to upskill myself. The course materials are excellent and the support is great.',
                'rating' => 5,
                'is_featured' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Michael Chen',
                'designation' => 'Data Scientist',
                'feedback' => 'Great learning experience! The instructors are knowledgeable and the content is up-to-date. Highly recommended for anyone looking to grow.',
                'rating' => 4,
                'is_featured' => false,
                'sort_order' => 3
            ]
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}