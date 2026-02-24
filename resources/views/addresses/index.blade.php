@extends('layouts.tabler')

@section('header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">My Addresses</h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('addresses.create') }}" class="btn btn-primary">
            Add Address
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row row-cards">
    @forelse($addresses as $address)
    <div class="col-md-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="card-title">{{ $address->address_name }} @if($address->is_default) <span class="badge bg-green-lt ms-2">Default</span> @endif</div>
                <p class="text-muted">
                    {{ $address->address_line_1 }}<br>
                    @if($address->address_line_2) {{ $address->address_line_2 }}<br> @endif
                    {{ $address->city }}, {{ $address->state }}<br>
                    {{ $address->country }}
                </p>
            </div>
            <div class="card-footer d-flex">
                <a href="{{ route('addresses.edit', $address) }}" class="btn btn-sm btn-light">Edit</a>
                <form action="{{ route('addresses.destroy', $address) }}" method="POST" class="ms-auto" onsubmit="return confirm('Are you sure?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-ghost-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center text-muted py-5">
                No addresses saved yet.
            </div>
        </div>
    </div>
    @endforelse
</div>
@endsection
