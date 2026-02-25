@extends('layouts.tabler')

@section('header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">Edit Request #{{ $request->id }}</h2>
        <div class="text-muted mt-1">{{ $request->service->category->name }} &raquo; {{ $request->service->name }}</div>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('requests.update', $request) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                @foreach($request->service->formTemplate->fields as $field)
                <div class="col-12">
                    <label class="form-label {{ $field->is_required ? 'required' : '' }}">{{ $field->label }}</label>

                    @php
                        $value = $request->details->where('form_field_id', $field->id)->first()?->field_value;
                    @endphp

                    @if($field->type === 'text')
                        <input type="text" name="fields[{{ $field->id }}]" class="form-control" value="{{ old('fields.'.$field->id, $value) }}" {{ $field->is_required ? 'required' : '' }}>
                    @elseif($field->type === 'textarea')
                        <textarea name="fields[{{ $field->id }}]" class="form-control" rows="3" {{ $field->is_required ? 'required' : '' }}>{{ old('fields.'.$field->id, $value) }}</textarea>
                    @elseif($field->type === 'date')
                        <input type="date" name="fields[{{ $field->id }}]" class="form-control" value="{{ old('fields.'.$field->id, $value) }}" {{ $field->is_required ? 'required' : '' }}>
                    @elseif($field->type === 'time')
                        <input type="time" name="fields[{{ $field->id }}]" class="form-control" value="{{ old('fields.'.$field->id, $value) }}" {{ $field->is_required ? 'required' : '' }}>
                    @elseif($field->type === 'select')
                        <select name="fields[{{ $field->id }}]" class="form-select" {{ $field->is_required ? 'required' : '' }}>
                            <option value="">Choose...</option>
                            @foreach($field->options as $option)
                                <option value="{{ $option->value }}" {{ old('fields.'.$field->id, $value) == $option->value ? 'selected' : '' }}>{{ $option->label }}</option>
                            @endforeach
                        </select>
                    @elseif($field->type === 'radio')
                        <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column">
                            @foreach($field->options as $option)
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="radio" name="fields[{{ $field->id }}]" value="{{ $option->value }}" class="form-selectgroup-input" {{ old('fields.'.$field->id, $value) == $option->value ? 'checked' : '' }} {{ $field->is_required ? 'required' : '' }}>
                                    <div class="form-selectgroup-label d-flex align-items-center p-3">
                                        <div class="me-3">
                                            <span class="form-selectgroup-check"></span>
                                        </div>
                                        <div>
                                            <span>{{ $option->label }}</span>
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @elseif($field->type === 'checkbox')
                        @php
                            $selectedValues = explode(', ', $value);
                        @endphp
                        <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column">
                            @foreach($field->options as $option)
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="checkbox" name="fields[{{ $field->id }}][]" value="{{ $option->value }}" class="form-selectgroup-input" {{ in_array($option->value, old('fields.'.$field->id, $selectedValues)) ? 'checked' : '' }}>
                                    <div class="form-selectgroup-label d-flex align-items-center p-3">
                                        <div class="me-3">
                                            <span class="form-selectgroup-check"></span>
                                        </div>
                                        <div>
                                            <span>{{ $option->label }}</span>
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @elseif($field->type === 'file')
                        @if($value)
                            <div class="mb-2">
                                <span class="badge bg-blue-lt">Current file: {{ basename($value) }}</span>
                            </div>
                        @endif
                        <input type="file" name="fields[{{ $field->id }}]" class="form-control" {{ $field->is_required && !$value ? 'required' : '' }}>
                    @endif

                    @if($field->help_text)
                        <small class="form-hint">{{ $field->help_text }}</small>
                    @endif
                </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex">
                <a href="{{ route('requests.show', $request) }}" class="btn btn-link">Cancel</a>
                <button type="submit" class="btn btn-primary ms-auto">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection
