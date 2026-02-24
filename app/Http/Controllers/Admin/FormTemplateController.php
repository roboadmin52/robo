<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FormTemplate;
use App\Models\FormField;
use App\Models\FieldOption;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FormTemplateController extends Controller
{
    public function index()
    {
        $templates = FormTemplate::with('service')->get();
        return view('admin.templates.index', compact('templates'));
    }

    public function create()
    {
        $services = Service::whereDoesntHave('formTemplate')->get();
        return view('admin.templates.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id|unique:form_templates,service_id',
            'name' => 'required|string|max:255',
            'fields' => 'required|array',
            'fields.*.label' => 'required|string',
            'fields.*.name' => 'required|string',
            'fields.*.type' => 'required|string',
        ]);

        DB::transaction(function () use ($request) {
            $template = FormTemplate::create([
                'service_id' => $request->service_id,
                'name' => $request->name,
            ]);

            foreach ($request->fields as $index => $fieldData) {
                $field = $template->fields()->create([
                    'label' => $fieldData['label'],
                    'name' => $fieldData['name'],
                    'type' => $fieldData['type'],
                    'is_required' => isset($fieldData['is_required']),
                    'sort_order' => $index,
                ]);

                if (isset($fieldData['options']) && !empty($fieldData['options'])) {
                    $options = explode(',', $fieldData['options']);
                    foreach ($options as $opt) {
                        $field->options()->create([
                            'label' => trim($opt),
                            'value' => trim($opt),
                        ]);
                    }
                }
            }
        });

        return redirect()->route('admin.templates.index')->with('success', 'Form template created successfully.');
    }

    public function edit(FormTemplate $template)
    {
        $template->load('fields.options');
        return view('admin.templates.edit', compact('template'));
    }
}
