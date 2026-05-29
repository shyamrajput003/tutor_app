<?php
// database/seeders/PackageDurationSeeder.php

namespace Database\Seeders;

use App\Models\PackageDuration;
use Illuminate\Database\Seeder;

class PackageDurationSeeder extends Seeder
{
    public function run()
    {
        $durations = [
            // Test Series Durations
            [
                'name' => '1 Month',
                'months' => 1,
                'days' => 30,
                'type' => 'test_series',
                'actual_price' => 999,
                'discount_price' => 499,
                'sort_order' => 1
            ],
            [
                'name' => '3 Months',
                'months' => 3,
                'days' => 90,
                'type' => 'test_series',
                'actual_price' => 2499,
                'discount_price' => 1299,
                'sort_order' => 2
            ],
            [
                'name' => '6 Months',
                'months' => 6,
                'days' => 180,
                'type' => 'test_series',
                'actual_price' => 4499,
                'discount_price' => 2299,
                'sort_order' => 3
            ],
            [
                'name' => '1 Year',
                'months' => 12,
                'days' => 365,
                'type' => 'test_series',
                'actual_price' => 7999,
                'discount_price' => 3999,
                'sort_order' => 4
            ],
            
            // Teacher Package Durations
            [
                'name' => '1 Month',
                'months' => 1,
                'days' => 30,
                'type' => 'teacher',
                'actual_price' => 1999,
                'discount_price' => 999,
                'sort_order' => 1
            ],
            [
                'name' => '3 Months',
                'months' => 3,
                'days' => 90,
                'type' => 'teacher',
                'actual_price' => 4999,
                'discount_price' => 2499,
                'sort_order' => 2
            ],
            [
                'name' => '6 Months',
                'months' => 6,
                'days' => 180,
                'type' => 'teacher',
                'actual_price' => 8999,
                'discount_price' => 4499,
                'sort_order' => 3
            ],
            [
                'name' => '1 Year',
                'months' => 12,
                'days' => 365,
                'type' => 'teacher',
                'actual_price' => 15999,
                'discount_price' => 7999,
                'sort_order' => 4
            ]
        ];

        foreach ($durations as $duration) {
            PackageDuration::updateOrCreate(
                [
                    'name' => $duration['name'],
                    'type' => $duration['type']
                ],
                $duration
            );
        }
    }
}