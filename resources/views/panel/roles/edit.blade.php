@extends('panel.layouts.app')

@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4>Edit Role</h4>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form class="needs-validation" novalidate action="{{ route('role_update', $role->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Role Title</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                name="name" value="{{ old('name', $role->name) }}">
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Permissions Table -->
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Permission Name</th>
                                        <th>Group Items</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($getPermissions as $permission)
                                    <tr>
                                        <td>{{ $permission['name'] }}</td>
                                        <td class="d-flex flex-wrap gap-4 justify-content-start align-items-center">
                                            @foreach($permission['group'] as $group)
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="group-{{ $group['id'] }}"
                                                    name="permission_id[]" value="{{ $group['id'] }}"
                                                    {{ in_array($group['id'], $role->permissions->pluck('id')->toArray()) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="group-{{ $group['id'] }}">
                                                    {{ $group['name'] }}
                                                </label>
                                            </div>
                                            @endforeach
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('role_list') }}" class="btn btn-secondary">Back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
