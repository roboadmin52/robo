<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\RequestStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = ServiceRequest::with(['user', 'service']);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $requests = $query->latest()->paginate(10);
        return view('admin.requests.index', compact('requests'));
    }

    public function show(ServiceRequest $request)
    {
        $request->load(['user', 'service.category', 'details.field', 'statusHistory']);
        $staff = \App\Models\User::role('Staff')->get();
        return view('admin.requests.show', compact('request', 'staff'));
    }

    public function updateStatus(Request $request, ServiceRequest $serviceRequest)
    {
        $request->validate([
            'status' => 'required|string',
            'staff_id' => 'nullable|exists:users,id',
            'comment' => 'nullable|string',
        ]);

        $oldStatus = $serviceRequest->status;
        $serviceRequest->update([
            'status' => $request->status,
            'staff_id' => $request->staff_id,
            'internal_notes' => $request->comment,
        ]);

        if ($oldStatus != $request->status) {
            RequestStatusHistory::create([
                'service_request_id' => $serviceRequest->id,
                'status' => $request->status,
                'changed_by' => Auth::id(),
                'comment' => $request->comment,
            ]);
        }

        return back()->with('success', 'Request updated successfully.');
    }
}
