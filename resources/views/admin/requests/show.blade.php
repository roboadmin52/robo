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
                        <div class="datagrid-content">{{ $request->service->name }} ({{ $request->service->category->name }})</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Submitted</div>
                        <div class="datagrid-content">{{ $request->created_at->format('d M Y, H:i') }}</div>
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
                        <div class="datagrid-content">
                            @if($detail->field->type === 'file')
                                <a href="{{ asset('storage/' . $detail->field_value) }}" target="_blank" class="btn btn-sm btn-ghost-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" /><path d="M7 11l5 5l5 -5" /><path d="M12 4l0 12" /></svg>
                                    View Attachment
                                </a>
                            @else
                                {{ $detail->field_value }}
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">Update Status & Assignment</h3>
            </div>
            <form action="{{ route('admin.requests.status', $request) }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            @foreach(['pending', 'assigned', 'in_progress', 'completed', 'cancelled'] as $status)
                                <option value="{{ $status }}" {{ $request->status == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Assign Staff</label>
                        <select name="staff_id" class="form-select">
                            <option value="">Unassigned</option>
                            @foreach($staff as $member)
                                <option value="{{ $member->id }}" {{ $request->staff_id == $member->id ? 'selected' : '' }}>{{ $member->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Internal Note</label>
                        <textarea name="comment" class="form-control" rows="3" placeholder="Add a reason or instructions...">{{ $request->internal_notes }}</textarea>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">Update Request</button>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Chat with Client</h3>
            </div>
            <div class="card-body">
                <a href="{{ route('chat.index', $request) }}" class="btn btn-outline-primary w-100">Open Chat Window</a>
            </div>
        </div>
    </div>
</div>
@endsection
