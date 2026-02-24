@extends('layouts.guest-tabler')

@section('content')
<form class="card card-md" action="{{ route('password.confirm') }}" method="post">
    @csrf
    <div class="card-body">
        <h2 class="card-title text-center mb-4">Confirm password</h2>
        <p class="text-muted mb-4">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </p>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-footer">
            <button type="submit" class="btn btn-primary w-100">Confirm</button>
        </div>
    </div>
</form>
@endsection
