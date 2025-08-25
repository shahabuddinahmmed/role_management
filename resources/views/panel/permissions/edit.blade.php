@extends('panel.layouts.app')
@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-sm-6">
            <div class="page-title-box">
                <h4>Update Role</h4> <!-- Updated title to be more specific -->
            </div>
        </div>
    </div>
    <!-- end page title -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form class="needs-validation" action="{{ route('role_update', $role->id) }}" method="POST"
                        novalidate>
                        @method("PUT")
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label" for="roleTitle">Update Role Title</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        id="roleTitle" name="name" placeholder="Role title"
                                        value="{{ old('name', $role->name) }}">
                                    <!-- Display validation error for the name field -->
                                    @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                    <!-- If no error, display valid feedback -->
                                    <!-- <div class="valid-feedback">
                                            Looks good!
                                        </div> -->
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div>
                            <button class="btn btn-sm btn-primary" type="submit">Update</button>
                            <a href="{{ route('role_list') }}" class="btn btn-sm btn-secondary">Back</a>
                        </div>
                    </form>
                    <!-- end form -->
                </div>
            </div>
            <!-- end card -->
        </div>
    </div>
</div>

@endsection