<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ServiceRequest;
use App\Models\PaymentLog;
use Illuminate\Http\Request;
use DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active_subscriptions' => DB::table('subscriptions')->whereNull('ends_at')->orWhere('ends_at', '>', now())->count(),
            'pending_requests' => ServiceRequest::where('status', 'pending')->count(),
            'monthly_revenue' => PaymentLog::whereMonth('created_at', now()->month)->sum('amount'),
        ];

        $recent_requests = ServiceRequest::with(['user', 'service'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_requests'));
    }
}
