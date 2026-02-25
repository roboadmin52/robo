@extends('layouts.tabler')

@section('header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">Edit Address</h2>
    </div>
</div>
@endsection

@section('content')
<div class="row row-cards">
    <div class="col-12">
        <form action="{{ route('addresses.update', $address) }}" method="POST" class="card">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">Address Label</label>
                        <input type="text" name="address_name" class="form-control @error('address_name') is-invalid @enderror" value="{{ old('address_name', $address->address_name) }}" required>
                        @error('address_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Address Line 1</label>
                        <input type="text" name="address_line_1" class="form-control @error('address_line_1') is-invalid @enderror" value="{{ old('address_line_1', $address->address_line_1) }}" required>
                        @error('address_line_1')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Address Line 2</label>
                        <input type="text" name="address_line_2" class="form-control" value="{{ old('address_line_2', $address->address_line_2) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city', $address->city) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">State / Emirate</label>
                        <select name="state" class="form-select">
                            @foreach(['Dubai', 'Abu Dhabi', 'Sharjah', 'Ajman', 'Umm Al Quwain', 'Ras Al Khaimah', 'Fujairah'] as $emirate)
                                <option value="{{ $emirate }}" {{ old('state', $address->state) == $emirate ? 'selected' : '' }}>{{ $emirate }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_default" value="1" {{ $address->is_default ? 'checked' : '' }}>
                            <span class="form-check-label">Set as default address</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <a href="{{ route('addresses.index') }}" class="btn btn-link">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Address</button>
            </div>
        </form>
    </div>
</div>
@endsection
