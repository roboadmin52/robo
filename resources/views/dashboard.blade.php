@extends('layouts.tabler')

@section('header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">
            Dashboard
        </h2>
    </div>
</div>
@endsection

@section('content')
<div class="row row-cards">
    <!-- Welcome card -->
    <div class="col-12">
        <div class="card card-md">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <h2 class="h1">Welcome back, {{ Auth::user()->name }}!</h2>
                        <div class="text-muted">
                            You have <span class="text-primary fw-bold">3</span> pending requests and your subscription is active.
                        </div>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('requests.create') }}" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                            New Request
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="col-sm-6 col-lg-3">
        <div class="card card-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="bg-primary text-white avatar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M12 10m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" /><path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855" /></svg>
                        </span>
                    </div>
                    <div class="col">
                        <div class="font-weight-medium">Total Requests</div>
                        <div class="text-muted">12 requests</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card card-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="bg-green text-white avatar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>
                        </span>
                    </div>
                    <div class="col">
                        <div class="font-weight-medium">Completed</div>
                        <div class="text-muted">9 requests</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Requests -->
    <div class="col-md-6 col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Requests</h3>
            </div>
            <div class="table-responsive">
                <table class="table card-table table-vcenter">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Housekeeping</td>
                            <td><span class="badge bg-warning">Pending</span></td>
                            <td class="text-muted">2 days ago</td>
                        </tr>
                        <tr>
                            <td>Car Wash</td>
                            <td><span class="badge bg-success">Completed</span></td>
                            <td class="text-muted">1 week ago</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Subscription Status -->
    <div class="col-md-6 col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Subscription</h3>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="text-muted mb-2">Usage: <strong>3/5</strong> requests used</div>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-primary" style="width: 60%" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" aria-label="60% Complete">
                            <span class="visually-hidden">60% Complete</span>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('subscriptions.index') }}" class="btn btn-outline-primary w-100">Manage Plan</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
