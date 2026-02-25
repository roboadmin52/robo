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

        DB::transaction(function () use ($request) {
            $serviceRequest = ServiceRequest::create([
                'user_id' => Auth::id(),
                'service_id' => $request->service_id,
                'status' => 'pending',
            ]);

            if ($request->has('fields')) {
                foreach ($request->fields as $fieldId => $value) {
                    RequestDetail::create([
                        'service_request_id' => $serviceRequest->id,
                        'form_field_id' => $fieldId,
                        'field_value' => is_array($value) ? implode(', ', $value) : $value,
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

        $request->validate([
            'fields' => 'nullable|array',
        ]);

        DB::transaction(function () use ($request, $serviceRequest) {
            // Delete old details and create new ones
            $serviceRequest->details()->delete();

            if ($request->has('fields')) {
                foreach ($request->fields as $fieldId => $value) {
                    RequestDetail::create([
                        'service_request_id' => $serviceRequest->id,
                        'form_field_id' => $fieldId,
                        'field_value' => is_array($value) ? implode(', ', $value) : $value,
                    ]);
                }
            }
        });

        return redirect()->route('requests.show', $serviceRequest)->with('success', 'Your request has been updated successfully.');
    }
}
