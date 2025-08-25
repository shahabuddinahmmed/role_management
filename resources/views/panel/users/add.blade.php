@extends('panel.layouts.app')

@section('content')

<style>
.custom-select-dropdown {
    position: relative;
    display: inline-block;
    width: 100%;
}

.custom-select-button {
    width: 100%;
    padding: 8px;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    background-color: #ffffff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
}

.custom-select-options {
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    max-height: 200px;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    background-color: #ffffff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    overflow-y: auto;
    z-index: 1000;
    display: none;
}

.custom-select-options .search-box {
    padding: 8px 10px;
}

.custom-select-options .search-box input {
    width: 100%;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    margin-bottom: 5px;
    padding-left: 8px;
}

.custom-select-options .dropdown-item {
    padding: 8px 12px;
    cursor: pointer;
}

.custom-select-options .dropdown-item:hover {
    background-color: #f8f9fa;
}
</style>

<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4>Create New Permission</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form class="needs-validation" novalidate action="{{ route('user_store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label" for="name">Name</label>
                                    <input type="text"
                                        class="form-control @error('name') is-invalid @enderror"
                                        id="name" placeholder="Enter name" name="name"
                                        value="{{ old('name') }}">
                                    @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label" for="email">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" placeholder="Enter Email" name="email" value="{{ old('email') }}">
                                    @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label" for="password">Password</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        id="password" placeholder="Enter Password" name="password" value="{{ old('password') }}">
                                    @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label" for="password_confirmation">Confirm Password</label>
                                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                                        id="password_confirmation" placeholder="Enter Confirm Password" name="password_confirmation" value="{{ old('password_confirmation') }}">
                                    @error('password_confirmation')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label">Select Role</label>
                                    <div class="custom-select-dropdown">
                                        <div class="custom-select-button" id="custom-select-button">
                                            <span>--Select an Option--</span><span class="mdi mdi-chevron-down"></span>
                                        </div>
                                        <div class="custom-select-options" id="custom-select-options">
                                            <div class="search-box">
                                                <input type="text" class="form-control" id="search-input"
                                                    placeholder="Search...">
                                            </div>
                                            @foreach($roles as $role)
                                                <div class="dropdown-item" data-value="{{ $role->id }}">{{ $role->name }}</div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <input type="hidden" id="selected-value" name="role_id"
                                        value="{{ old('role_id') }}">
                                    <!-- Add the name attribute and retain the old value -->
                                    @error('role_id')
                                    <div class="invalid-feedback d-block">
                                        <!-- Display the error message -->
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <!-- end row -->
                        <div>
                            <button class="btn btn-sm btn-primary" type="submit">Save</button>
                            <a href="{{ route('user_list') }}" class="btn btn-sm btn-secondary">Back</a>
                        </div>
                    </form>

                    <!-- end form -->
                </div>
            </div>
            <!-- end card -->
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const titleInput = document.getElementById('permission_title');
    const slugInput = document.getElementById('slug');
    let userEditedSlug = false;

    // Function to generate slug from title
    function generateSlug(value) {
        return value.trim().toLowerCase()
            .replace(/[^\w\s-]/g, '') // Remove invalid characters
            .replace(/\s+/g, '-') // Replace spaces with -
            .replace(/--+/g, '-'); // Replace multiple - with single -
    }

    // Update slug automatically while typing in title
    titleInput.addEventListener('input', function() {
        if (!userEditedSlug) {
            slugInput.value = generateSlug(this.value);
        }
    });

    // Allow user to manually edit slug
    slugInput.addEventListener('input', function() {
        userEditedSlug = true; // User has manually edited the slug
    });

    // Revert to automatic slug generation when title is changed if the slug field is empty
    titleInput.addEventListener('change', function() {
        if (slugInput.value === '') {
            userEditedSlug = false; // User has not manually edited the slug
            slugInput.value = generateSlug(this.value);
        }
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const customSelectButton = document.getElementById('custom-select-button');
    const customSelectOptions = document.getElementById('custom-select-options');
    const dropdownItems = document.querySelectorAll('.dropdown-item');
    const searchInput = document.getElementById('search-input');
    const selectedValue = document.getElementById('selected-value');

    // Toggle dropdown on button click
    customSelectButton.addEventListener('click', function () {
        customSelectOptions.style.display = customSelectOptions.style.display === 'block' ? 'none' : 'block';
    });

    // Filter options based on search input
    searchInput.addEventListener('input', function () {
        const searchTerm = searchInput.value.toLowerCase();
        dropdownItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // Select item and close dropdown
    dropdownItems.forEach(item => {
        item.addEventListener('click', function () {
            customSelectButton.querySelector('span').textContent = item.textContent; // Update button text
            selectedValue.value = item.getAttribute('data-value'); // Update hidden input value
            customSelectOptions.style.display = 'none'; // Close dropdown
        });
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function (event) {
        if (!event.target.closest('.custom-select-dropdown')) {
            customSelectOptions.style.display = 'none';
        }
    });
});

</script>
@endsection