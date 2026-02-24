@extends('layouts.tabler')

@section('header')
<div class="row g-2 align-items-center">
    <div class="col">
        <h2 class="page-title">Roles & Permissions</h2>
    </div>
    <div class="col-auto ms-auto d-print-none">
        <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
            Create new role
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap">
            <thead>
                <tr>
                    <th>Role Name</th>
                    <th>Permissions</th>
                    <th class="w-1"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($roles as $role)
                <tr>
                    <td>{{ $role->name }}</td>
                    <td>
                        @foreach($role->permissions as $permission)
                            <span class="badge bg-blue-lt">{{ $permission->name }}</span>
                        @endforeach
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-light">Edit</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
