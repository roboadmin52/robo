@extends('layouts.tabler')

@section('header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">Manage Request #{{ $request->id }}</h2>
    </div>
</div>
@endsection

@section('content')
<div class="row row-cards">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">User & Service</h3>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">Client</div>
                        <div class="datagrid-content">{{ $request->user->name }} ({{ $request->user->email }})</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Phone</div>
                        <div class="datagrid-content">{{ $request->user->phone }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Service</div>
                        <div class="datagrid-content">{{ $request->service->name }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Request Details</h3>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    @foreach($request->details as $detail)
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ $detail->field->label }}</div>
                        <div class="datagrid-content">{{ $detail->field_value }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">Update Status</h3>
            </div>
            <form action="{{ route('admin.requests.status', $request) }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="pending" {{ $request->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="assigned" {{ $request->status == 'assigned' ? 'selected' : '' }}>Assigned</option>
                            <option value="in_progress" {{ $request->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed" {{ $request->status == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $request->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Internal Note / Comment</label>
                        <textarea name="comment" class="form-control" rows="3" placeholder="Add a reason for status change..."></textarea>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
