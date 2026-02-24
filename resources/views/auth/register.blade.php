@extends('layouts.guest-tabler')

@section('content')
<form class="card card-md" action="{{ route('register') }}" method="post" autocomplete="off" novalidate>
    @csrf
    <div class="card-body">
        <h2 class="card-title text-center mb-4">Create new account</h2>

        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Enter name" value="{{ old('name') }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Enter email" value="{{ old('email') }}" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Phone Number</label>
            <div class="row g-2">
                <div class="col-4">
                    <select name="country_code" class="form-select @error('country_code') is-invalid @enderror">
                        <option value="+971" {{ old('country_code') == '+971' ? 'selected' : '' }}>UAE (+971)</option>
                        <option value="+966" {{ old('country_code') == '+966' ? 'selected' : '' }}>KSA (+966)</option>
                        <option value="+974" {{ old('country_code') == '+974' ? 'selected' : '' }}>Qatar (+974)</option>
                        <option value="+973" {{ old('country_code') == '+973' ? 'selected' : '' }}>Bahrain (+973)</option>
                        <option value="+965" {{ old('country_code') == '+965' ? 'selected' : '' }}>Kuwait (+965)</option>
                        <option value="+968" {{ old('country_code') == '+968' ? 'selected' : '' }}>Oman (+968)</option>
                        <option value="+1" {{ old('country_code') == '+1' ? 'selected' : '' }}>USA (+1)</option>
                        <option value="+44" {{ old('country_code') == '+44' ? 'selected' : '' }}>UK (+44)</option>
                    </select>
                </div>
                <div class="col-8">
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="501234567" value="{{ old('phone') }}" required>
                </div>
            </div>
            @error('phone')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Gender</label>
            <div class="form-selectgroup">
                <label class="form-selectgroup-item">
                    <input type="radio" name="gender" value="Male" class="form-selectgroup-input" {{ old('gender') == 'Male' ? 'checked' : '' }}>
                    <span class="form-selectgroup-label">Male</span>
                </label>
                <label class="form-selectgroup-item">
                    <input type="radio" name="gender" value="Female" class="form-selectgroup-input" {{ old('gender') == 'Female' ? 'checked' : '' }}>
                    <span class="form-selectgroup-label">Female</span>
                </label>
            </div>
            @error('gender')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Nationality</label>
            <select name="nationality" class="form-select @error('nationality') is-invalid @enderror">
                <option value="">Select Nationality</option>
                <option value="Emirati" {{ old('nationality') == 'Emirati' ? 'selected' : '' }}>Emirati</option>
                <option value="Indian" {{ old('nationality') == 'Indian' ? 'selected' : '' }}>Indian</option>
                <option value="Pakistani" {{ old('nationality') == 'Pakistani' ? 'selected' : '' }}>Pakistani</option>
                <option value="British" {{ old('nationality') == 'British' ? 'selected' : '' }}>British</option>
                <option value="American" {{ old('nationality') == 'American' ? 'selected' : '' }}>American</option>
                <option value="Other" {{ old('nationality') == 'Other' ? 'selected' : '' }}>Other</option>
            </select>
            @error('nationality')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" autocomplete="new-password" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
        </div>

        <div class="mb-3">
            <label class="form-check">
                <input type="checkbox" name="terms" class="form-check-input @error('terms') is-invalid @enderror" required>
                <span class="form-check-label">I agree to the <a href="./terms-of-service.html" tabindex="-1">terms and policy</a>.</span>
            </label>
            @error('terms')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-primary w-100">Create new account</button>
        </div>
    </div>
</form>
<div class="text-center text-muted mt-3">
    Already have account? <a href="{{ route('login') }}" tabindex="-1">Sign in</a>
</div>
@endsection
