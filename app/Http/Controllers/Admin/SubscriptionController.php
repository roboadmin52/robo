<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Cashier\Subscription;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::with('user')->paginate(10);
        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    public function show($id)
    {
        $subscription = Subscription::findOrFail($id);
        return view('admin.subscriptions.show', compact('subscription'));
    }

    public function cancel($id)
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->cancelNow();
        return back()->with('success', 'Subscription cancelled immediately.');
    }
}
