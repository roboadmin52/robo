<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function index()
    {
        $plans = SubscriptionPlan::all();
        $user = Auth::user();
        $currentSubscription = $user->subscription('default');

        return view('subscriptions.index', compact('plans', 'currentSubscription'));
    }

    public function checkout(Request $request, $planId)
    {
        $plan = SubscriptionPlan::findOrFail($planId);

        if (!$plan->stripe_plan_id) {
            return back()->with('error', 'This plan is not currently available for automated checkout.');
        }

        return $request->user()
            ->newSubscription('default', $plan->stripe_plan_id)
            ->checkout([
                'success_url' => route('subscriptions.success'),
                'cancel_url' => route('subscriptions.index'),
            ]);
    }

    public function success()
    {
        return redirect()->route('subscriptions.index')->with('success', 'Subscription successful!');
    }

    public function cancel()
    {
        Auth::user()->subscription('default')->cancel();
        return back()->with('success', 'Subscription cancelled.');
    }

    public function resume()
    {
        Auth::user()->subscription('default')->resume();
        return back()->with('success', 'Subscription resumed.');
    }
}
