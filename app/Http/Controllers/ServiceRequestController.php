<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\RequestDetail;
use App\Models\UserSubscriptionUsage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ServiceRequestController extends Controller
{
    public function index()
    {
        $requests = ServiceRequest::where('user_id', Auth::id())
            ->with('service')
            ->latest()
            ->paginate(10);
        return view('requests.index', compact('requests'));
    }

    public function create()
    {
        $user = Auth::user();

        if (!$user->subscribed('default')) {
            return redirect()->route('subscriptions.index')->with('error', 'You need an active subscription to make requests.');
        }

        $subscription = $user->subscription('default');
        $plan = \App\Models\SubscriptionPlan::where('stripe_plan_id', $subscription->stripe_price)->first();

        if (!$plan) {
             // Fallback or handle error
             return redirect()->route('subscriptions.index')->with('error', 'Subscription plan not found.');
        }

        $usage = UserSubscriptionUsage::where('user_id', $user->id)
            ->where('period_end', '>', now())
            ->first();

        if (!$usage) {
            $usage = UserSubscriptionUsage::create([
                'user_id' => $user->id,
                'requests_limit' => $plan->request_limit,
                'period_start' => now(),
                'period_end' => now()->addMonth(),
            ]);
        }

        if ($usage->requests_used >= $usage->requests_limit) {
            return redirect()->route('subscriptions.index')->with('error', 'You have reached your monthly request limit.');
        }

        $categories = ServiceCategory::where('is_active', true)->with('services')->get();
        return view('requests.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'fields' => 'nullable|array',
        ]);

        // Dynamic Validation
        $service = Service::with('formTemplate.fields')->findOrFail($request->service_id);
        $rules = [];
        $messages = [];

        foreach ($service->formTemplate->fields as $field) {
            $fieldKey = "fields.{$field->id}";
            $fieldRules = [];

            if ($field->is_required) {
                $fieldRules[] = 'required';
            } else {
                $fieldRules[] = 'nullable';
            }

            if ($field->type === 'file') {
                $fieldRules[] = 'file';
                $fieldRules[] = 'max:10240'; // 10MB limit
                $fieldRules[] = 'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx';
            }

            if ($field->validation_rules) {
                $fieldRules = array_merge($fieldRules, explode('|', $field->validation_rules));
            }

            $rules[$fieldKey] = $fieldRules;
            $messages["{$fieldKey}.required"] = "The {$field->label} field is required.";
        }

        $request->validate($rules, $messages);

        DB::transaction(function () use ($request) {
            $serviceRequest = ServiceRequest::create([
                'user_id' => Auth::id(),
                'service_id' => $request->service_id,
                'status' => 'pending',
            ]);

            if ($request->has('fields')) {
                foreach ($request->fields as $fieldId => $value) {
                    $field = \App\Models\FormField::find($fieldId);
                    $fieldValue = $value;

                    if ($field && $field->type === 'file' && $request->hasFile("fields.$fieldId")) {
                        $path = $request->file("fields.$fieldId")->store('request_attachments', 'public');
                        $fieldValue = $path;
                    } elseif (is_array($value)) {
                        $fieldValue = implode(', ', $value);
                    }

                    RequestDetail::create([
                        'service_request_id' => $serviceRequest->id,
                        'form_field_id' => $fieldId,
                        'field_value' => $fieldValue,
                    ]);
                }
            }

            // Increment usage
            $usage = UserSubscriptionUsage::where('user_id', Auth::id())
                ->where('period_end', '>', now())
                ->first();
            if ($usage) {
                $usage->increment('requests_used');
            }
        });

        return redirect()->route('requests.index')->with('success', 'Your request has been submitted successfully.');
    }

    public function show(ServiceRequest $request)
    {
        if ($request->user_id !== Auth::id()) {
            abort(403);
        }
        $request->load(['service.category', 'details.field', 'statusHistory']);
        return view('requests.show', compact('request'));
    }

    public function edit(ServiceRequest $request)
    {
        if ($request->user_id !== Auth::id() || $request->status !== 'pending') {
            abort(403, 'Only pending requests can be modified.');
        }

        $request->load(['service.category', 'details.field']);
        $categories = ServiceCategory::where('is_active', true)->with('services')->get();

        return view('requests.edit', compact('request', 'categories'));
    }

    public function update(Request $request, ServiceRequest $serviceRequest)
    {
        if ($serviceRequest->user_id !== Auth::id() || $serviceRequest->status !== 'pending') {
            abort(403, 'Only pending requests can be modified.');
        }

        // Dynamic Validation
        $service = $serviceRequest->service()->with('formTemplate.fields')->first();
        $rules = [];
        $messages = [];

        foreach ($service->formTemplate->fields as $field) {
            $fieldKey = "fields.{$field->id}";
            $fieldRules = [];

            // For update, if it's a file and already exists, it's not strictly required unless user re-uploads
            $hasFile = $serviceRequest->details()->where('form_field_id', $field->id)->exists();

            if ($field->is_required && !$hasFile) {
                $fieldRules[] = 'required';
            } else {
                $fieldRules[] = 'nullable';
            }

            if ($field->type === 'file') {
                $fieldRules[] = 'file';
                $fieldRules[] = 'max:10240';
                $fieldRules[] = 'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx';
            }

            if ($field->validation_rules) {
                $fieldRules = array_merge($fieldRules, explode('|', $field->validation_rules));
            }

            $rules[$fieldKey] = $fieldRules;
            $messages["{$fieldKey}.required"] = "The {$field->label} field is required.";
        }

        $request->validate($rules, $messages);

        DB::transaction(function () use ($request, $serviceRequest) {
            $oldDetails = $serviceRequest->details->keyBy('form_field_id');
            $serviceRequest->details()->delete();

            if ($request->has('fields')) {
                foreach ($request->fields as $fieldId => $value) {
                    $field = \App\Models\FormField::find($fieldId);
                    $fieldValue = $value;

                    if ($field && $field->type === 'file') {
                        if ($request->hasFile("fields.$fieldId")) {
                            $path = $request->file("fields.$fieldId")->store('request_attachments', 'public');
                            $fieldValue = $path;
                        } else {
                            // Keep old file path if it exists
                            $fieldValue = $oldDetails->get($fieldId)?->field_value;
                        }
                    } elseif (is_array($value)) {
                        $fieldValue = implode(', ', $value);
                    }

                    RequestDetail::create([
                        'service_request_id' => $serviceRequest->id,
                        'form_field_id' => $fieldId,
                        'field_value' => $fieldValue,
                    ]);
                }
            }
        });

        return redirect()->route('requests.show', $serviceRequest)->with('success', 'Your request has been updated successfully.');
    }
}
