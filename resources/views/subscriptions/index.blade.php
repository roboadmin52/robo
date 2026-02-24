@extends('layouts.tabler')

@section('header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">Subscription Plans</h2>
    </div>
</div>
@endsection

@section('content')
<div class="row row-cards">
    @if(session('success'))
        <div class="col-12">
            <div class="alert alert-success">{{ session('success') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="col-12">
            <div class="alert alert-danger">{{ session('error') }}</div>
        </div>
    @endif

    @if($currentSubscription && $currentSubscription->valid())
        <div class="col-12">
            <div class="card card-md">
                <div class="card-status-top bg-green"></div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="h1">Current Plan: {{ ucfirst($currentSubscription->type) }}</h3>
                            <div class="text-muted">
                                Your subscription is active.
                                @if($currentSubscription->onGracePeriod())
                                    It will expire on {{ $currentSubscription->ends_at->format('M d, Y') }}.
                                @else
                                    Next billing date: {{ \Carbon\Carbon::createFromTimestamp(Auth::user()->asStripeCustomer()->subscriptions->data[0]->current_period_end)->format('M d, Y') }}
                                @endif
                            </div>
                        </div>
                        <div class="col-auto">
                            @if($currentSubscription->onGracePeriod())
                                <form action="{{ route('subscriptions.resume') }}" method="POST">
                                    @csrf
                                    <button class="btn btn-success">Resume Subscription</button>
                                </form>
                            @else
                                <form action="{{ route('subscriptions.cancel') }}" method="POST">
                                    @csrf
                                    <button class="btn btn-outline-danger">Cancel Subscription</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @foreach($plans as $plan)
    <div class="col-sm-6 col-lg-4">
        <div class="card card-md">
            @if($plan->name == 'Premium')
                <div class="card-status-top bg-primary"></div>
                <div class="ribbon bg-primary">Best Value</div>
            @endif
            <div class="card-body text-center">
                <div class="text-uppercase text-muted font-weight-medium">{{ $plan->name }}</div>
                <div class="display-5 fw-bold my-3">{{ number_format($plan->price, 0) }} AED</div>
                <ul class="list-unstyled lh-lg">
                    <li><strong>{{ $plan->request_limit }}</strong> Requests per month</li>
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1 text-success" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>
                        Standard Support
                    </li>
                    @if($plan->name != 'Basic')
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1 text-success" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>
                            Priority Processing
                        </li>
                    @endif
                </ul>
                <div class="text-center mt-4">
                    @if($currentSubscription && $currentSubscription->stripe_price == $plan->stripe_plan_id && $currentSubscription->valid())
                        <button class="btn btn-success w-100 disabled">Current Plan</button>
                    @else
                        <a href="{{ route('subscriptions.checkout', $plan->id) }}" class="btn btn-primary w-100">
                            Choose Plan
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
