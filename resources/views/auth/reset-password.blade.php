@extends('layouts.guest-tabler')

@section('content')
<form class="card card-md" action="{{ route('password.store') }}" method="post">
    @csrf
    <input type="hidden" name="token" value="{{ $request->route('token') }}">
    <div class="card-body">
        <h2 class="card-title text-center mb-4">Reset password</h2>
        <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $request->email) }}" required readonly>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
        </div>
        <div class="form-footer">
            <button type="submit" class="btn btn-primary w-100">Reset Password</button>
        </div>
    </div>
</form>
@endsection
