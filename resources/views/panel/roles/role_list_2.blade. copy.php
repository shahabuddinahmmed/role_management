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
                        <div class="input-group">
                            <input type="date" name="start_date" class="form-control" placeholder="Start Date" value="{{ request('start_date') }}">
                            <input type="date" name="end_date" class="form-control" placeholder="End Date" value="{{ request('end_date') }}">
                            
                            <!-- Dropdown for file format selection -->
                            <select name="format" class="form-select">
                                <option value="csv" {{ request('format') === 'csv' ? 'selected' : '' }}>CSV</option>
                                <option value="excel" {{ request('format') === 'excel' ? 'selected' : '' }}>Excel</option>
                            </select>

                            <button class="btn btn-primary" type="submit">Export</button>
                        </div>
                    </form>
                </div>
                <div class="col-6">
                    <!-- Search Form -->
                    <form method="GET" action="{{ route('role_list') }}" class="mb-3">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search Roles" value="{{ request('search') }}">
                            <button class="btn btn-primary" type="submit">Search</button>
                        </div>

                        <!-- Items Per Page Dropdown -->
                        <div class="input-group mt-2">
                            <select name="items_per_page" class="form-select" onchange="this.form.submit()">
                                <option value="2" {{ request('items_per_page') == 2 ? 'selected' : '' }}>2</option>
                                <option value="3" {{ request('items_per_page') == 3 ? 'selected' : '' }}>3</option>
                                <option value="25" {{ request('items_per_page') == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ request('items_per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('items_per_page') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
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
                                <form action="{{ route('role_change_status', $item->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-{{ $item->status === 1 ? 'success' : 'warning' }}">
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
                            <td colspan="5">No roles found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination Controls -->
                <div class="pagination-wrapper">
                    <ul class="pagination">
                        {{-- First Page Link --}}
                        <li class="page-item {{ $roles->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $roles->url(1) . '&items_per_page=' . request('items_per_page') }}">First</a>
                        </li>

                        {{-- Previous Page Link --}}
                        <li class="page-item {{ $roles->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $roles->previousPageUrl() . '&items_per_page=' . request('items_per_page') }}">« Previous</a>
                        </li>

                        {{-- Pagination Elements --}}
                        @foreach ($roles->getUrlRange(1, $roles->lastPage()) as $page => $url)
                            <li class="page-item {{ $page == $roles->currentPage() ? 'active' : '' }}">
                                <a class="page-link" href="{{ $url . '&items_per_page=' . request('items_per_page') }}">{{ $page }}</a>
                            </li>
                        @endforeach

                        {{-- Next Page Link --}}
                        <li class="page-item {{ $roles->hasMorePages() ? '' : 'disabled' }}">
                            <a class="page-link" href="{{ $roles->nextPageUrl() . '&items_per_page=' . request('items_per_page') }}">Next »</a>
                        </li>

                        {{-- Last Page Link --}}
                        <li class="page-item {{ $roles->currentPage() == $roles->lastPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $roles->url($roles->lastPage()) . '&items_per_page=' . request('items_per_page') }}">Last</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- end row -->
</div>
<!-- container-fluid -->
@endsection
