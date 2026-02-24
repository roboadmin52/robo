@extends('layouts.tabler')

@section('header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">Form Templates</h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('admin.templates.create') }}" class="btn btn-primary">
            Create new template
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row row-cards">
    @foreach($templates as $template)
    <div class="col-md-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">{{ $template->name }}</h3>
                <p class="text-muted">Linked to: <strong>{{ $template->service->name }}</strong></p>
                <div class="mt-3">
                    <span class="badge bg-blue-lt">{{ $template->fields->count() }} Fields</span>
                </div>
            </div>
            <div class="card-footer text-end">
                <a href="#" class="btn btn-sm btn-light">Edit</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
