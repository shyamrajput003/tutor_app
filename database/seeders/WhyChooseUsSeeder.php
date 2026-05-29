<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WhyChooseUs;
use App\Models\WhyChooseFeature;

class WhyChooseUsSeeder extends Seeder
{
    public function run()
    {
        $whyChooseUs = WhyChooseUs::create([
            'tagline' => 'Why Choose Us',
            'title' => 'Built on Trust: Discover Why Our Customers Choose us',
            'description' => 'Explore a diverse selection of courses all in one platform, designed to cater to various learning needs and interests, making education more accessible and convenient.',
            'button_text' => 'Know More',
            'button_link' => '/about',
            'instructor_count' => '100',
            'instructor_text' => 'Professional Instructor',
            'is_active' => true
        ]);
        
        // Create features
        $features = [
            [
                'title' => 'Flexible Schedule',
                'description' => 'That allows employees to choose their working hours within certain limits.',
                'sort_order' => 1
            ],
            [
                'title' => 'Job Grantee',
                'description' => 'This guarantee ensures that anyone who wants to work can find a job, usually provided.',
                'sort_order' => 2
            ],
            [
                'title' => '24 Hours Support',
                'description' => 'Our assistance is available to give support our students for 24 hours 7days in week.',
                'sort_order' => 3
            ],
            [
                'title' => 'Provide Certificate',
                'description' => 'This phrase refers to the action of giving or issuing an official document.',
                'sort_order' => 4
            ]
        ];
        
        foreach ($features as $feature) {
            $whyChooseUs->features()->create($feature);
        }
    }
}