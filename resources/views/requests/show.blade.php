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
                        <div class="datagrid-content">{{ $detail->field_value }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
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
