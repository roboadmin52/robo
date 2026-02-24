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
        SubscriptionPlan::updateOrCreate(
            ['name' => 'Basic'],
            ['price' => 15.00, 'request_limit' => 3, 'stripe_plan_id' => 'price_basic_dummy']
        );

        SubscriptionPlan::updateOrCreate(
            ['name' => 'Standard'],
            ['price' => 55.00, 'request_limit' => 5, 'stripe_plan_id' => 'price_standard_dummy']
        );

        SubscriptionPlan::updateOrCreate(
            ['name' => 'Premium'],
            ['price' => 155.00, 'request_limit' => 15, 'stripe_plan_id' => 'price_premium_dummy']
        );
    }
}
