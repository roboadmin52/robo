@extends('layouts.tabler')

@section('header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">Create Form Template</h2>
    </div>
</div>
@endsection

@section('content')
<form action="{{ route('admin.templates.store') }}" method="POST">
    @csrf
    <div class="row row-cards">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Service</label>
                        <select name="service_id" class="form-select @error('service_id') is-invalid @enderror" required>
                            <option value="">Select Service</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}">{{ $service->name }} ({{ $service->category->name }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Template Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Car Wash Details" required>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Form Fields</h3>
                    <div class="card-actions">
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addField()">Add Field</button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="fields-container">
                        <!-- Fields added here -->
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">Save Template</button>
                </div>
            </div>
        </div>
    </div>
</form>

<template id="field-template">
    <div class="field-row border p-3 mb-3 bg-light rounded" data-index="{INDEX}">
        <div class="row g-2">
            <div class="col-md-4">
                <label class="form-label">Label</label>
                <input type="text" name="fields[{INDEX}][label]" class="form-control" placeholder="e.g. Preferred Date" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Name (Slug)</label>
                <input type="text" name="fields[{INDEX}][name]" class="form-control" placeholder="e.g. pref_date" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Type</label>
                <select name="fields[{INDEX}][type]" class="form-select" required>
                    <option value="text">Text</option>
                    <option value="textarea">Textarea</option>
                    <option value="number">Number</option>
                    <option value="date">Date</option>
                    <option value="time">Time</option>
                    <option value="select">Select</option>
                    <option value="radio">Radio</option>
                    <option value="checkbox">Checkbox</option>
                </select>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-8">
                <label class="form-label small">Options (Comma separated for Select/Radio/Checkbox)</label>
                <input type="text" name="fields[{INDEX}][options]" class="form-control form-control-sm" placeholder="Option 1, Option 2">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <label class="form-check form-switch mb-1">
                    <input class="form-check-input" type="checkbox" name="fields[{INDEX}][is_required]">
                    <span class="form-check-label small">Required</span>
                </label>
                <button type="button" class="btn btn-sm btn-ghost-danger ms-auto" onclick="this.closest('.field-row').remove()">Remove</button>
            </div>
        </div>
    </div>
</template>

<script>
    let fieldCount = 0;
    function addField() {
        const container = document.getElementById('fields-container');
        const template = document.getElementById('field-template').innerHTML;
        const html = template.replace(/{INDEX}/g, fieldCount);
        container.insertAdjacentHTML('beforeend', html);
        fieldCount++;
    }
    // Add first field automatically
    window.onload = addField;
</script>
@endsection
