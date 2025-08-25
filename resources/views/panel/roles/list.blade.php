@extends('panel.layouts.app')
@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex justify-content-between">
                <h4>Roles List</h4>
                <a href="{{ route('role_add') }}" class="btn btn-sm btn-primary">Add Role</a>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="container-fluid">
            <div class="row">
                <div class="col-6">
                    <form method="GET" action="{{ route('role_export') }}" enctype="multipart/form-data">
                        <div class="row g-3">
                            <!-- Start Date Field -->
                            <div class="col-md-4 col-sm-6">
                                <div class="input-group">
                                    <span class="input-group-text">From</span>
                                    <input type="date" name="start_date" class="form-control" placeholder="Start Date"
                                        value="{{ request('start_date') }}">
                                </div>
                            </div>

                            <!-- End Date Field -->
                            <div class="col-md-4 col-sm-6">
                                <div class="input-group">
                                    <span class="input-group-text">To</span>
                                    <input type="date" name="end_date" class="form-control" placeholder="End Date"
                                        value="{{ request('end_date') }}">
                                </div>
                            </div>

                            <!-- Format and Button Field -->
                            <div class="col-md-4 col-sm-12 d-flex align-items-start">
                                <div class="input-group w-100">
                                    <select name="format" class="form-select">
                                        <option value="csv" {{ request('format') === 'csv' ? 'selected' : '' }}>CSV
                                        </option>
                                        <option value="excel" {{ request('format') === 'excel' ? 'selected' : '' }}>
                                            Excel</option>
                                    </select>
                                    <button class="btn btn-primary" type="submit">Export</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-6">
                    <!-- Search Form -->
                    <form method="GET" action="{{ route('role_list') }}" class="mb-3">
                        <div class="row g-3">
                            <!-- Items Per Page Dropdown -->
                            <div class="col-md-6 col-lg-3">
                                <div class="input-group">
                                    <label class="input-group-text" for="items_per_page">Items</label>
                                    <select name="items_per_page" class="form-select" id="items_per_page"
                                        onchange="this.form.submit()">
                                        <option value="10" {{ request('items_per_page') == 10 ? 'selected' : '' }}>10
                                        </option>
                                        <option value="15" {{ request('items_per_page') == 15 ? 'selected' : '' }}>15
                                        </option>
                                        <option value="25" {{ request('items_per_page') == 25 ? 'selected' : '' }}>25
                                        </option>
                                        <option value="50" {{ request('items_per_page') == 50 ? 'selected' : '' }}>50
                                        </option>
                                        <option value="100" {{ request('items_per_page') == 100 ? 'selected' : '' }}>100
                                        </option>
                                        <option value="500" {{ request('items_per_page') == 500 ? 'selected' : '' }}>500
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <!-- Sorting Dropdown -->
                            <div class="col-md-6 col-lg-3">
                                <div class="input-group">
                                    <label class="input-group-text" for="sort_order">Sort By</label>
                                    <select name="sort_order" class="form-select" id="sort_order"
                                        onchange="this.form.submit()">
                                        <option value="asc" {{ request('sort_order') === 'asc' ? 'selected' : '' }}>
                                            Ascending</option>
                                        <option value="desc" {{ request('sort_order') === 'desc' ? 'selected' : '' }}>
                                            Descending</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Search Field -->
                            <div class="col-md-6 col-lg-6">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Search Roles"
                                        value="{{ request('search') }}" id="search-input">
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
                            <th>ID</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        @forelse($roles as $item)
                        <tr>
                            <td>{{ ($roles->currentPage() - 1) * $roles->perPage() + $loop->iteration }}</td>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->name }}</td>
                            <td>
                                <form action="{{ route('role_change_status', $item->id) }}" method="POST"
                                    style="display: inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="btn btn-sm btn-{{ $item->status === 1 ? 'success' : 'warning' }}">
                                        {{ $item->status === 1 ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <a href="{{ route('role_edit', $item->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <a href="{{ route('role_delete', $item->id) }}" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">No roles found</td>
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
                                <li class="page-item {{ $roles->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link"
                                        href="{{ $roles->url(1) . '&items_per_page=' . request('items_per_page', 10) . '&sort_order=' . request('sort_order', 'asc') }}">
                                        First
                                    </a>
                                </li>

                                {{-- Previous Page Link --}}
                                <li class="page-item {{ $roles->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link"
                                        href="{{ $roles->previousPageUrl() . '&items_per_page=' . request('items_per_page', 10) . '&sort_order=' . request('sort_order', 'asc') }}">
                                        « Previous
                                    </a>
                                </li>

                                {{-- Pagination Elements --}}
                                @foreach ($roles->getUrlRange(1, $roles->lastPage()) as $page => $url)
                                <li class="page-item {{ $page == $roles->currentPage() ? 'active' : '' }}">
                                    <a class="page-link"
                                        href="{{ $url . '&items_per_page=' . request('items_per_page', 10) . '&sort_order=' . request('sort_order', 'asc') }}">
                                        {{ $page }}
                                    </a>
                                </li>
                                @endforeach

                                {{-- Next Page Link --}}
                                <li class="page-item {{ $roles->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link"
                                        href="{{ $roles->nextPageUrl() . '&items_per_page=' . request('items_per_page', 10) . '&sort_order=' . request('sort_order', 'asc') }}">
                                        Next »
                                    </a>
                                </li>

                                {{-- Last Page Link --}}
                                <li
                                    class="page-item {{ $roles->currentPage() == $roles->lastPage() ? 'disabled' : '' }}">
                                    <a class="page-link"
                                        href="{{ $roles->url($roles->lastPage()) . '&items_per_page=' . request('items_per_page', 10) . '&sort_order=' . request('sort_order', 'asc') }}">
                                        Last
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end row -->
</div>
<!-- container-fluid -->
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