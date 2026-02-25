@extends('layouts.tabler')

@section('header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">Request Details #{{ $request->id }}</h2>
    </div>
</div>
@endsection

@section('content')
<div class="row row-cards">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">Information</h3>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">Service</div>
                        <div class="datagrid-content">{{ $request->service->name }} ({{ $request->service->category->name }})</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Status</div>
                        <div class="datagrid-content">
                            <span class="badge bg-blue-lt">{{ ucfirst($request->status) }}</span>
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">Date Submitted</div>
                        <div class="datagrid-content">{{ $request->created_at->format('d M Y, H:i') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Submitted Details</h3>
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
        @if($request->status === 'pending')
        <div class="card mb-3">
            <div class="card-body">
                <a href="{{ route('requests.edit', $request) }}" class="btn btn-outline-primary w-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 20h4l10.5 -10.5a1.5 1.5 0 0 0 -4 -4l-10.5 10.5v4" /><line x1="13.5" y1="6.5" x2="17.5" y2="10.5" /></svg>
                    Modify Request
                </a>
            </div>
        </div>
        @endif
        <div class="card mb-3">
            <div class="card-body">
                <a href="{{ route('chat.index', $request) }}" class="btn btn-primary w-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 20l1.3 -3.9a9 8 0 1 1 3.4 2.9l-4.7 1" /><path d="M12 12l0 .01" /><path d="M9 12l0 .01" /><path d="M15 12l0 .01" /></svg>
                    Chat with Support
                </a>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Status History</h3>
            </div>
            <div class="card-body">
                <ul class="list list-timeline">
                    @foreach($request->statusHistory as $history)
                    <li>
                        <div class="list-timeline-icon bg-blue"></div>
                        <div class="list-timeline-content">
                            <div class="list-timeline-time">{{ $history->created_at->diffForHumans() }}</div>
                            <p class="list-timeline-title">Status changed to <strong>{{ ucfirst($history->status) }}</strong></p>
                            @if($history->comment)
                                <p class="text-muted">{{ $history->comment }}</p>
                            @endif
                        </div>
                    </li>
                    @endforeach
                    <li>
                        <div class="list-timeline-icon bg-green"></div>
                        <div class="list-timeline-content">
                            <div class="list-timeline-time">{{ $request->created_at->diffForHumans() }}</div>
                            <p class="list-timeline-title">Request Created</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
