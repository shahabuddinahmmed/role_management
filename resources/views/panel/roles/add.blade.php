@extends('panel.layouts.app')

@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4>Create New Role</h4>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form class="needs-validation" novalidate action="{{ route('role_insert') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label" for="validationCustom01">Role Title</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        id="validationCustom01" placeholder="Role title" name="name"
                                        value="{{ old('name') }}">
                                    @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="mb-3">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Permission Name</th>
                                                <th>Group Items</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($getPermissions as $permission)
                                            <tr>
                                                <td class="align-middle">
                                                    <span>{{ $permission['name'] }}</span>
                                                </td>
                                                <td class="d-flex flex-wrap gap-4 justify-content-start align-items-center">
                                                    @foreach($permission['group'] as $group)
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="group-{{ $group['id'] }}" name="permission_id[]" value="{{ $group['id'] }}">
                                                        <label class="form-check-label" for="group-{{ $group['id'] }}" style="margin-left: 5px;">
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
                                @error('permission_id')
                                    <div class="alert alert-warning mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div>
                            <button class="btn btn-sm btn-primary" type="submit">Save</button>
                            <a href="{{ route('role_list') }}" class="btn btn-sm btn-secondary">Back</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
