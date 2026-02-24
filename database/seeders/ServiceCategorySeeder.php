<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Home Management', 'icon' => 'home'],
            ['name' => 'Errands', 'icon' => 'shopping-cart'],
            ['name' => 'Express Delivery', 'icon' => 'truck-delivery'],
            ['name' => 'Auto Care', 'icon' => 'car'],
            ['name' => 'Travel', 'icon' => 'plane-departure'],
            ['name' => 'Entertainment', 'icon' => 'ticket'],
            ['name' => 'Dining', 'icon' => 'tools-kitchen-2'],
            ['name' => 'Health & Wellness', 'icon' => 'heart-handshake'],
            ['name' => 'Business Support', 'icon' => 'briefcase'],
            ['name' => 'Event Planning', 'icon' => 'calendar-event'],
            ['name' => 'Out of Town', 'icon' => 'map-pin'],
        ];

        foreach ($categories as $category) {
            ServiceCategory::create($category);
        }
    }
}
