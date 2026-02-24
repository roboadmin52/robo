@extends('layouts.guest-tabler')

@section('content')
<div x-data="{ step: 1 }">
    <form class="card card-md" action="{{ route('register') }}" method="post" autocomplete="off" novalidate>
        @csrf
        <div class="card-body">
            <h2 class="card-title text-center mb-4">Create new account</h2>

            <div class="mb-4">
                <ul class="steps steps-green steps-counter my-4">
                    <li class="step-item" :class="{ 'active': step === 1 }">Account info</li>
                    <li class="step-item" :class="{ 'active': step === 2 }">Profile details</li>
                    <li class="step-item" :class="{ 'active': step === 3 }">Confirmation</li>
                </ul>
            </div>

            <!-- Step 1: Account Info -->
            <div x-show="step === 1">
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

                <div class="form-footer">
                    <button type="button" @click="step = 2" class="btn btn-primary w-100">Next Step</button>
                </div>
            </div>

            <!-- Step 2: Profile Details -->
            <div x-show="step === 2" x-cloak>
                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <div class="row g-2">
                        <div class="col-5">
                            <select name="country_code" class="form-select @error('country_code') is-invalid @enderror">
                                <option value="+971" {{ old('country_code') == '+971' ? 'selected' : '' }}>
                                    UAE (+971)
                                </option>
                                <option value="+966" {{ old('country_code') == '+966' ? 'selected' : '' }}>
                                    KSA (+966)
                                </option>
                                <option value="+974" {{ old('country_code') == '+974' ? 'selected' : '' }}>
                                    Qatar (+974)
                                </option>
                                <option value="+973" {{ old('country_code') == '+973' ? 'selected' : '' }}>
                                    Bahrain (+973)
                                </option>
                                <option value="+44" {{ old('country_code') == '+44' ? 'selected' : '' }}>
                                    UK (+44)
                                </option>
                            </select>
                        </div>
                        <div class="col-7">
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
                    <input list="nationalities" name="nationality" class="form-control @error('nationality') is-invalid @enderror" placeholder="Type to search..." value="{{ old('nationality') }}">
                    <datalist id="nationalities">
                        <option value="Emirati">
                        <option value="Indian">
                        <option value="Pakistani">
                        <option value="British">
                        <option value="American">
                        <option value="Filipino">
                        <option value="Egyptian">
                        <option value="Jordanian">
                    </datalist>
                    @error('nationality')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-footer d-flex">
                    <button type="button" @click="step = 1" class="btn btn-link link-secondary me-auto">Back</button>
                    <button type="button" @click="step = 3" class="btn btn-primary">Next Step</button>
                </div>
            </div>

            <!-- Step 3: Confirmation -->
            <div x-show="step === 3" x-cloak>
                <div class="mb-3">
                    <label class="form-check">
                        <input type="checkbox" name="terms" class="form-check-input @error('terms') is-invalid @enderror" required>
                        <span class="form-check-label">I agree to the <a href="#" tabindex="-1">terms and policy</a>.</span>
                    </label>
                    @error('terms')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <p class="text-muted">By clicking "Create new account", you agree to join Robobotica and receive our concierge services.</p>

                <div class="form-footer d-flex">
                    <button type="button" @click="step = 2" class="btn btn-link link-secondary me-auto">Back</button>
                    <button type="submit" class="btn btn-primary">Create new account</button>
                </div>
            </div>
        </div>
    </form>
    <div class="text-center text-muted mt-3">
        Already have account? <a href="{{ route('login') }}" tabindex="-1">Sign in</a>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection
