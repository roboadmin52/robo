@extends('layouts.tabler')

@section('header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">Add New Address</h2>
    </div>
</div>
@endsection

@section('content')
<div class="row row-cards">
    <div class="col-12">
        <form action="{{ route('addresses.store') }}" method="POST" class="card">
            @csrf
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">Address Label (e.g. Home, Office)</label>
                        <input type="text" name="address_name" class="form-control @error('address_name') is-invalid @enderror" placeholder="Home" value="{{ old('address_name') }}" required>
                        @error('address_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Address Line 1</label>
                        <input type="text" name="address_line_1" class="form-control @error('address_line_1') is-invalid @enderror" value="{{ old('address_line_1') }}" required>
                        @error('address_line_1')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Address Line 2</label>
                        <input type="text" name="address_line_2" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">State / Emirate</label>
                        <select name="state" class="form-select">
                            <option value="Dubai">Dubai</option>
                            <option value="Abu Dhabi">Abu Dhabi</option>
                            <option value="Sharjah">Sharjah</option>
                            <option value="Ajman">Ajman</option>
                            <option value="Umm Al Quwain">Umm Al Quwain</option>
                            <option value="Ras Al Khaimah">Ras Al Khaimah</option>
                            <option value="Fujairah">Fujairah</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_default" value="1">
                            <span class="form-check-label">Set as default address</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <a href="{{ route('addresses.index') }}" class="btn btn-link">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Address</button>
            </div>
        </form>
    </div>
</div>
@endsection
