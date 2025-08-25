@extends('panel.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex justify-content-between">
                <h4>Users List</h4>
                @if($controller->actionPermission('add-user'))
                    <a href="{{ route('user_add') }}" class="btn btn-sm btn-primary">Add User</a>
                @endif
            </div>
        </div>
    </div>
    <!-- End page title -->

    <div class="row">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <!-- Search Form -->
                    <form method="GET" action="{{ route('user_store') }}" class="mb-3">
                        <div class="row g-3">
                            <!-- Items Per Page Dropdown -->
                            <div class="col-md-6 col-lg-3">
                                <div class="input-group">
                                    <label class="input-group-text" for="items_per_page">Items</label>
                                    <select name="items_per_page" class="form-select" id="items_per_page" onchange="this.form.submit()">
                                        <option value="10" {{ request('items_per_page') == 10 ? 'selected' : '' }}>10</option>
                                        <option value="15" {{ request('items_per_page') == 15 ? 'selected' : '' }}>15</option>
                                        <option value="25" {{ request('items_per_page') == 25 ? 'selected' : '' }}>25</option>
                                        <option value="50" {{ request('items_per_page') == 50 ? 'selected' : '' }}>50</option>
                                        <option value="100" {{ request('items_per_page') == 100 ? 'selected' : '' }}>100</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Sorting Dropdown -->
                            <div class="col-md-6 col-lg-3">
                                <div class="input-group">
                                    <label class="input-group-text" for="sort_order">Sort By</label>
                                    <select name="sort_order" class="form-select" id="sort_order" onchange="this.form.submit()">
                                        <option value="asc" {{ request('sort_order') === 'asc' ? 'selected' : '' }}>Ascending</option>
                                        <option value="desc" {{ request('sort_order') === 'desc' ? 'selected' : '' }}>Descending</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Search Field -->
                            <div class="col-md-6 col-lg-6">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Search users" value="{{ request('search') }}" id="search-input">
                                    <button class="btn btn-primary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table -->
            <div class="table-wrapper">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            @if($controller->actionPermission('edit-user'))
                                <th>Status</th>
                            @endif
                            @if($controller->actionPermission('edit-user') && $controller->actionPermission('delete-user'))
                                <th>Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        @forelse($users as $user)
                        <tr>
                            <td>{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role ? $user->role->name : 'N/A' }}</td>
                            @if($controller->actionPermission('edit-user'))
                            <td>
                                <form action="{{ route('user_update', $user->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-{{ $user->status === 1 ? 'success' : 'warning' }}">
                                        {{ $user->status === 1 ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            @endif
                            @if($controller->actionPermission('edit-user') && $controller->actionPermission('delete-user'))
                            <td>
                                @if($controller->actionPermission('edit-user'))
                                    <a href="{{ route('user_edit', $user->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                @endif
                                @if($controller->actionPermission('delete-user'))
                                <form action="{{ route('user_delete', $user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                                @endif
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">No users found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination Controls -->
                <div class="row">
                    <div class="col-12 d-flex justify-content-end">
                        <div class="pagination-wrapper">
                            <ul class="pagination">
                                {{-- First Page Link --}}
                                <li class="page-item {{ $users->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $users->url(1) . '&items_per_page=' . request('items_per_page', 10) . '&sort_order=' . request('sort_order', 'asc') }}">First</a>
                                </li>

                                {{-- Previous Page Link --}}
                                <li class="page-item {{ $users->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $users->previousPageUrl() . '&items_per_page=' . request('items_per_page', 10) . '&sort_order=' . request('sort_order', 'asc') }}">« Previous</a>
                                </li>

                                {{-- Pagination Elements --}}
                                @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                                <li class="page-item {{ $page == $users->currentPage() ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $url . '&items_per_page=' . request('items_per_page', 10) . '&sort_order=' . request('sort_order', 'asc') }}">{{ $page }}</a>
                                </li>
                                @endforeach

                                {{-- Next Page Link --}}
                                <li class="page-item {{ $users->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $users->nextPageUrl() . '&items_per_page=' . request('items_per_page', 10) . '&sort_order=' . request('sort_order', 'asc') }}">Next »</a>
                                </li>

                                {{-- Last Page Link --}}
                                <li class="page-item {{ $users->currentPage() == $users->lastPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $users->url($users->lastPage()) . '&items_per_page=' . request('items_per_page', 10) . '&sort_order=' . request('sort_order', 'asc') }}">Last</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End row -->
</div>
<!-- Container-fluid -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('search-input');
        let debounceTimer;

        searchInput.addEventListener('keyup', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function () {
                // Trigger the form submission
                searchInput.form.submit();
            }, 500); // .5 seconds debounce
        });
    });
</script>
@endsection
