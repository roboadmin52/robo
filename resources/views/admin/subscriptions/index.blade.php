@extends('layouts.tabler')

@section('header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">User Subscriptions</h2>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap datatable">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Plan</th>
                    <th>Status</th>
                    <th>Price ID</th>
                    <th>Ends At</th>
                    <th class="w-1"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($subscriptions as $subscription)
                <tr>
                    <td>
                        <div class="d-flex py-1 align-items-center">
                            <span class="avatar me-2" style="background-image: url(https://preview.tabler.io/static/avatars/000m.jpg)"></span>
                            <div class="flex-fill">
                                <div class="font-weight-medium">{{ $subscription->user->name }}</div>
                                <div class="text-muted"><a href="#" class="text-reset">{{ $subscription->user->email }}</a></div>
                            </div>
                        </div>
                    </td>
                    <td>{{ ucfirst($subscription->type) }}</td>
                    <td>
                        @if($subscription->valid())
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Expired</span>
                        @endif
                    </td>
                    <td>{{ $subscription->stripe_price }}</td>
                    <td>{{ $subscription->ends_at ? $subscription->ends_at->format('d M Y') : 'N/A' }}</td>
                    <td class="text-end">
                        @if($subscription->valid())
                            <form action="{{ route('admin.subscriptions.cancel', $subscription->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                <button class="btn btn-sm btn-danger">Cancel Now</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer d-flex align-items-center">
        {{ $subscriptions->links() }}
    </div>
</div>
@endsection
