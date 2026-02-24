<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\FormTemplate;
use App\Models\FormField;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Home Management
        $homeMgmt = ServiceCategory::where('name', 'Home Management')->first();
        if ($homeMgmt) {
            $housekeeping = Service::updateOrCreate(['name' => 'Housekeeping'], ['service_category_id' => $homeMgmt->id]);
            $template = FormTemplate::updateOrCreate(['service_id' => $housekeeping->id], ['name' => 'Housekeeping Form']);
            $this->createFields($template, [
                ['label' => 'Preferred Date', 'name' => 'date', 'type' => 'date', 'req' => true],
                ['label' => 'Hours Needed', 'name' => 'hours', 'type' => 'number', 'req' => true],
                ['label' => 'Materials Needed?', 'name' => 'materials', 'type' => 'select', 'options' => 'Yes,No', 'req' => true],
            ]);
        }

        // 2. Auto Care
        $autoCare = ServiceCategory::where('name', 'Auto Care')->first();
        if ($autoCare) {
            $carWash = Service::updateOrCreate(['name' => 'Car Wash'], ['service_category_id' => $autoCare->id]);
            $template = FormTemplate::updateOrCreate(['service_id' => $carWash->id], ['name' => 'Car Wash Form']);
            $this->createFields($template, [
                ['label' => 'Car Model', 'name' => 'car_model', 'type' => 'text', 'req' => true],
                ['label' => 'Service Type', 'name' => 'type', 'type' => 'select', 'options' => 'Basic,Internal,Full Detailing', 'req' => true],
            ]);
        }

        // 3. Errands
        $errands = ServiceCategory::where('name', 'Errands')->first();
        if ($errands) {
            $grocery = Service::updateOrCreate(['name' => 'Grocery Shopping'], ['service_category_id' => $errands->id]);
            $template = FormTemplate::updateOrCreate(['service_id' => $grocery->id], ['name' => 'Grocery Form']);
            $this->createFields($template, [
                ['label' => 'Store Name', 'name' => 'store', 'type' => 'text'],
                ['label' => 'Shopping List', 'name' => 'list', 'type' => 'textarea', 'req' => true],
            ]);
        }

        // 4. Express Delivery
        $delivery = ServiceCategory::where('name', 'Express Delivery')->first();
        if ($delivery) {
            $food = Service::updateOrCreate(['name' => 'Food Delivery'], ['service_category_id' => $delivery->id]);
            $template = FormTemplate::updateOrCreate(['service_id' => $food->id], ['name' => 'Food Delivery Form']);
            $this->createFields($template, [
                ['label' => 'Restaurant Name', 'name' => 'restaurant', 'type' => 'text', 'req' => true],
                ['label' => 'Order Details', 'name' => 'order', 'type' => 'textarea', 'req' => true],
            ]);
        }

        // Add remaining general services for others
        $cats = ServiceCategory::whereNotIn('name', ['Home Management', 'Auto Care', 'Errands', 'Express Delivery'])->get();
        foreach ($cats as $cat) {
            Service::updateOrCreate(['name' => 'General ' . $cat->name], ['service_category_id' => $cat->id]);
        }
    }

    private function createFields($template, $fields) {
        $template->fields()->delete();
        foreach ($fields as $index => $f) {
            $field = $template->fields()->create([
                'label' => $f['label'],
                'name' => $f['name'],
                'type' => $f['type'],
                'is_required' => $f['req'] ?? false,
                'sort_order' => $index,
            ]);
            if (isset($f['options'])) {
                foreach (explode(',', $f['options']) as $opt) {
                    $field->options()->create(['label' => $opt, 'value' => $opt]);
                }
            }
        }
    }
}
