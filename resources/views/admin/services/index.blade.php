@extends('layouts.tabler')

@section('header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">Services</h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
            Create new service
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table card-table table-vcenter">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Name</th>
                    <th>Form Template</th>
                    <th>Status</th>
                    <th class="w-1"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($services as $service)
                <tr>
                    <td>{{ $service->category->name }}</td>
                    <td>{{ $service->name }}</td>
                    <td>
                        @if($service->formTemplate)
                            <span class="badge bg-blue-lt">Defined</span>
                        @else
                            <span class="badge bg-yellow-lt">Missing</span>
                        @endif
                    </td>
                    <td>
                        @if($service->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-light">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $services->links() }}
    </div>
</div>
@endsection
