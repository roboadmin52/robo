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
    <div class="col-md-8">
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
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Select from Map</h3>
            </div>
            <div class="card-body">
                <div class="ratio ratio-4x3 bg-light border d-flex align-items-center justify-content-center mb-3">
                    <div class="text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-map-2 text-muted" width="48" height="48" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M12 18.5l-3 -1.5l-6 3v-13l6 -3l6 3l6 -3v7.5"></path>
                            <path d="M9 4v13"></path>
                            <path d="M15 7v5.5"></path>
                            <path d="M21.121 20.121a3 3 0 1 0 -4.242 0c.418 .419 1.125 1.045 2.121 1.879c1.051 -.89 1.759 -1.516 2.121 -1.879z"></path>
                            <path d="M19 18v.01"></path>
                        </svg>
                        <p class="mt-2 text-muted small">Interactive Map Simulator</p>
                    </div>
                </div>
                <button type="button" class="btn btn-outline-primary w-100 btn-sm" onclick="alert('Map pinpointing would auto-fill the address fields in a production environment with Google Maps API key.')">
                    Pinpoint Location
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
