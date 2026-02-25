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
        $categories = [
            'Home Management' => [
                'Housekeeping' => [
                    ['label' => 'Preferred Date', 'name' => 'date', 'type' => 'date', 'req' => true],
                    ['label' => 'Preferred Time', 'name' => 'time', 'type' => 'time', 'req' => true],
                    ['label' => 'Hours Needed', 'name' => 'hours', 'type' => 'number', 'req' => true],
                    ['label' => 'Materials Needed?', 'name' => 'materials', 'type' => 'select', 'options' => 'Yes,No', 'req' => true],
                    ['label' => 'List Materials', 'name' => 'material_list', 'type' => 'textarea', 'req' => true, 'parent' => 'materials', 'value' => 'Yes'],
                ],
                'Laundry' => [
                    ['label' => 'Item Count', 'name' => 'items', 'type' => 'number', 'req' => true],
                    ['label' => 'Service Type', 'name' => 'service_type', 'type' => 'select', 'options' => 'Wash & Fold,Iron Only,Dry Clean'],
                ]
            ],
            'Auto Care' => [
                'Car Wash' => [
                    ['label' => 'Car Model', 'name' => 'car_model', 'type' => 'text', 'req' => true],
                    ['label' => 'Service Type', 'name' => 'type', 'type' => 'select', 'options' => 'Basic,Internal,Full Detailing', 'req' => true],
                ],
                'Maintenance' => [
                    ['label' => 'Kilometers', 'name' => 'kms', 'type' => 'number'],
                    ['label' => 'Issue Description', 'name' => 'issue', 'type' => 'textarea'],
                ]
            ],
            'Errands' => [
                'Grocery Shopping' => [
                    ['label' => 'Store Name', 'name' => 'store', 'type' => 'text'],
                    ['label' => 'Shopping List', 'name' => 'list', 'type' => 'textarea', 'req' => true],
                ],
                'Gift Shopping' => [
                    ['label' => 'Recipient', 'name' => 'recipient', 'type' => 'text'],
                    ['label' => 'Gift Type', 'name' => 'gift_type', 'type' => 'text'],
                    ['label' => 'Budget (AED)', 'name' => 'budget', 'type' => 'number'],
                ]
            ],
            'Express Delivery' => [
                'Food Delivery' => [
                    ['label' => 'Restaurant', 'name' => 'restaurant', 'type' => 'text', 'req' => true],
                    ['label' => 'Order Details', 'name' => 'order', 'type' => 'textarea', 'req' => true],
                ],
                'Courier' => [
                    ['label' => 'Pickup Address', 'name' => 'pickup', 'type' => 'textarea', 'req' => true],
                    ['label' => 'Delivery Address', 'name' => 'delivery', 'type' => 'textarea', 'req' => true],
                ]
            ],
            'Travel' => [
                'Hotel Reservations' => [
                    ['label' => 'Check-in Date', 'name' => 'checkin', 'type' => 'date', 'req' => true],
                    ['label' => 'Check-out Date', 'name' => 'checkout', 'type' => 'date', 'req' => true],
                    ['label' => 'Guests', 'name' => 'guests', 'type' => 'number', 'req' => true],
                ]
            ],
            'Entertainment' => [
                'Event Tickets' => [
                    ['label' => 'Event Name', 'name' => 'event', 'type' => 'text', 'req' => true],
                    ['label' => 'Quantity', 'name' => 'qty', 'type' => 'number', 'req' => true],
                ]
            ],
            'Dining' => [
                'Restaurant Reservations' => [
                    ['label' => 'Date', 'name' => 'date', 'type' => 'date', 'req' => true],
                    ['label' => 'Time', 'name' => 'time', 'type' => 'time', 'req' => true],
                    ['label' => 'Number of People', 'name' => 'people', 'type' => 'number', 'req' => true],
                    ['label' => 'Smoking Area?', 'name' => 'smoking', 'type' => 'radio', 'options' => 'Yes,No', 'req' => true],
                    ['label' => 'Special Occasion', 'name' => 'occasion', 'type' => 'checkbox', 'options' => 'Birthday,Anniversary,Business Meeting'],
                ]
            ],
            'Health & Wellness' => [
                'Spa Treatment' => [
                    ['label' => 'Preferred Date', 'name' => 'date', 'type' => 'date'],
                    ['label' => 'Treatment Type', 'name' => 'treatment', 'type' => 'text'],
                ]
            ],
            'Business Support' => [
                'Data Entry' => [
                    ['label' => 'Description', 'name' => 'desc', 'type' => 'textarea', 'req' => true],
                    ['label' => 'Data Files', 'name' => 'files', 'type' => 'file', 'req' => false],
                    ['label' => 'Deadline', 'name' => 'deadline', 'type' => 'date'],
                ]
            ],
            'Event Planning' => [
                'Venue Selection' => [
                    ['label' => 'Event Type', 'name' => 'event_type', 'type' => 'text'],
                    ['label' => 'Guest Count', 'name' => 'guests', 'type' => 'number'],
                ]
            ],
            'Out of Town' => [
                'Pet Sitting' => [
                    ['label' => 'Pet Type', 'name' => 'pet', 'type' => 'text', 'req' => true],
                    ['label' => 'Start Date', 'name' => 'start', 'type' => 'date', 'req' => true],
                    ['label' => 'End Date', 'name' => 'end', 'type' => 'date', 'req' => true],
                ]
            ]
        ];

        foreach ($categories as $catName => $services) {
            $cat = ServiceCategory::where('name', $catName)->first();
            if (!$cat) continue;

            foreach ($services as $svcName => $fields) {
                $service = Service::updateOrCreate(
                    ['name' => $svcName, 'service_category_id' => $cat->id],
                    ['description' => $svcName . ' services in UAE']
                );

                $template = FormTemplate::updateOrCreate(
                    ['service_id' => $service->id],
                    ['name' => $svcName . ' Request Form']
                );

                $this->createFields($template, $fields);
            }
        }
    }

    private function createFields($template, $fields) {
        $template->fields()->delete();
        $createdFields = [];
        foreach ($fields as $index => $f) {
            $data = [
                'label' => $f['label'],
                'name' => $f['name'],
                'type' => $f['type'],
                'is_required' => $f['req'] ?? false,
                'sort_order' => $index,
            ];

            if (isset($f['parent'])) {
                $parentField = $template->fields()->where('name', $f['parent'])->first();
                if ($parentField) {
                    $data['parent_field_id'] = $parentField->id;
                    $data['parent_field_value'] = $f['value'];
                }
            }

            $field = $template->fields()->create($data);
            $createdFields[$f['name']] = $field;

            if (isset($f['options'])) {
                foreach (explode(',', $f['options']) as $opt) {
                    $field->options()->create(['label' => $opt, 'value' => $opt]);
                }
            }
        }
    }
}
