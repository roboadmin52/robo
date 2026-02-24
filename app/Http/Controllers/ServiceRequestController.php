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
        // Check if user has an active subscription and remaining requests
        $user = Auth::user();

        // Simplistic check for now - in Phase 4 we integrated Stripe,
        // but for testing we can also check the usage table.
        /*
        $usage = UserSubscriptionUsage::where('user_id', $user->id)
            ->where('period_end', '>', now())
            ->first();

        if (!$usage || $usage->requests_used >= $usage->requests_limit) {
            return redirect()->route('subscriptions.index')->with('error', 'You have reached your monthly request limit or do not have an active subscription.');
        }
        */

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
            /*
            $usage = UserSubscriptionUsage::where('user_id', Auth::id())->first();
            if ($usage) {
                $usage->increment('requests_used');
            }
            */
        });

        return redirect()->route('requests.index')->with('success', 'Your request has been submitted successfully.');
    }

    public function show(ServiceRequest $request)
    {
        $this->authorize('view', $request);
        $request->load(['service.category', 'details.field', 'statusHistory']);
        return view('requests.show', compact('request'));
    }
}
