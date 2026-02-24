<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $assigned_requests = ServiceRequest::where('status', 'assigned')
            ->with(['user', 'service'])
            ->latest()
            ->paginate(10);

        return view('staff.dashboard', compact('assigned_requests'));
    }
}
