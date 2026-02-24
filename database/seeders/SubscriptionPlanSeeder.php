<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SubscriptionPlan::create([
            'name' => 'Basic',
            'price' => 15.00,
            'request_limit' => 3,
        ]);

        SubscriptionPlan::create([
            'name' => 'Standard',
            'price' => 55.00,
            'request_limit' => 5,
        ]);

        SubscriptionPlan::create([
            'name' => 'Premium',
            'price' => 155.00,
            'request_limit' => 15,
        ]);
    }
}
