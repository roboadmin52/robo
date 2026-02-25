@extends('layouts.tabler')

@section('header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">My Requests</h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('requests.create') }}" class="btn btn-primary">
            New Request
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap">
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Date Submitted</th>
                    <th class="w-1"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $request)
                <tr>
                    <td>{{ $request->service->name }}</td>
                    <td>
                        @php
                            $statusClass = match($request->status) {
                                'pending' => 'bg-warning',
                                'assigned' => 'bg-info',
                                'in_progress' => 'bg-primary',
                                'completed' => 'bg-success',
                                'cancelled' => 'bg-secondary',
                                default => 'bg-light'
                            };
                        @endphp
                        <span class="badge {{ $statusClass }}">{{ ucfirst($request->status) }}</span>
                    </td>
                    <td>{{ $request->created_at->format('d M Y, H:i') }}</td>
                    <td class="text-end">
                        <div class="btn-list flex-nowrap justify-content-end">
                            <a href="{{ route('requests.show', $request) }}" class="btn btn-sm btn-light">View</a>
                            @if($request->status === 'pending')
                            <a href="{{ route('requests.edit', $request) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">No requests found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $requests->links() }}
    </div>
</div>
@endsection
