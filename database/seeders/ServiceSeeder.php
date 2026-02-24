<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\FormTemplate;
use App\Models\FormField;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $homeMgmt = ServiceCategory::where('name', 'Home Management')->first();
        if ($homeMgmt) {
            $housekeeping = Service::create([
                'service_category_id' => $homeMgmt->id,
                'name' => 'Housekeeping',
                'description' => 'Professional home cleaning services'
            ]);

            $template = FormTemplate::create([
                'service_id' => $housekeeping->id,
                'name' => 'Housekeeping Request Form'
            ]);

            FormField::create([
                'form_template_id' => $template->id,
                'label' => 'Preferred Date',
                'name' => 'preferred_date',
                'type' => 'date',
                'is_required' => true,
                'sort_order' => 1
            ]);

            FormField::create([
                'form_template_id' => $template->id,
                'label' => 'Preferred Time',
                'name' => 'preferred_time',
                'type' => 'time',
                'is_required' => true,
                'sort_order' => 2
            ]);

            FormField::create([
                'form_template_id' => $template->id,
                'label' => 'Number of Hours',
                'name' => 'hours',
                'type' => 'number',
                'is_required' => true,
                'sort_order' => 3
            ]);
        }

        $autoCare = ServiceCategory::where('name', 'Auto Care')->first();
        if ($autoCare) {
            Service::create([
                'service_category_id' => $autoCare->id,
                'name' => 'Car Wash',
                'description' => 'Mobile car wash at your doorstep'
            ]);
        }

        // Add one service for each remaining category to ensure all have at least one
        $remainingCategories = ServiceCategory::whereNotIn('name', ['Home Management', 'Auto Care'])->get();
        foreach ($remainingCategories as $cat) {
            Service::create([
                'service_category_id' => $cat->id,
                'name' => 'General ' . $cat->name,
                'description' => 'Sample service for ' . $cat->name
            ]);
        }
    }
}
