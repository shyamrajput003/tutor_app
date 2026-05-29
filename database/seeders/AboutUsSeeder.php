<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AboutUs;

class AboutUsSeeder extends Seeder
{
    public function run()
    {
        AboutUs::create([
            // ========== LEFT SIDE ==========
            // Main images (default null, will use fallback)
            'left_image_1' => null,
            'left_image_2' => null,
            
            // Shape images
            'shape_1' => null,
            'shape_2' => null,
            'left_shape_1' => null,
            'img_shape_1' => null,
            'experience_box_shape' => null,
            
            // Experience box
            'experience_icon' => null,
            'experience_years' => '25',
            'experience_years_text' => 'Years',
            'experience_text' => 'of experience',
            
            // Awards box
            'awards_count' => '45',
            'awards_text' => 'Awards Winning',
            
            // ========== RIGHT SIDE ==========
            // Basic info
            'tagline' => 'About Us',
            'title' => 'Our Story: Built On Values, Driven By Innovation',
            'title_shape_image' => null,
            'description' => 'We are dedicated to transforming education through digital innovation, making learning more accessible, engaging, and effective for everyone. By integrating cutting-edge technology, we aim to create an inclusive and dynamic learning environment.',
            
            // Mission Section
            'mission_title' => 'Our Mission:',
            'mission_text' => 'To provide innovative digital education solutions that empower learners and educators, fostering a culture to growing your value',
            'mission_icon' => null,
            
            // Vision Section
            'vision_title' => 'Our Vision',
            'vision_text' => 'To provide innovative digital education solutions that empower learners and educators, fostering a culture to growing your value',
            'vision_icon' => null,
            
            // Button & Live Class
            'button_text' => 'Know More',
            'button_link' => '/about',
            'live_class_text' => 'Live Class',
            'live_class_shape' => null,
            
            // Status
            'is_active' => true
        ]);
    }
}