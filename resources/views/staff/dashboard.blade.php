@extends('layouts.tabler')

@section('header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">Staff Portal</h2>
    </div>
</div>
@endsection

@section('content')
<div class="row row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Assigned Requests</h3>
            </div>
            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Service</th>
                            <th>Status</th>
                            <th>Assigned</th>
                            <th class="w-1"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assigned_requests as $request)
                        <tr>
                            <td>{{ $request->user->name }}</td>
                            <td>{{ $request->service->name }}</td>
                            <td>
                                <span class="badge bg-blue-lt">{{ $request->status }}</span>
                            </td>
                            <td>{{ $request->updated_at->diffForHumans() }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.requests.show', $request) }}" class="btn btn-sm btn-light">View</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                {{ $assigned_requests->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
