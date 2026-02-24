@extends('layouts.tabler')

@section('header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">Manage Service Requests</h2>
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
                    <th>Service</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th class="w-1"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($requests as $request)
                <tr>
                    <td>{{ $request->user->name }}</td>
                    <td>{{ $request->service->name }}</td>
                    <td>
                        <span class="badge bg-yellow-lt">{{ $request->status }}</span>
                    </td>
                    <td>{{ $request->created_at->format('d M Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.requests.show', $request) }}" class="btn btn-sm btn-light">Manage</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $requests->links() }}
    </div>
</div>
@endsection
