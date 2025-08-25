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
                            <td colspan="4">No roles found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination Controls -->
                <div class="pagination-wrapper">
                    <ul class="pagination">
                        {{-- First Page Link --}}
                        @if ($roles->onFirstPage())
                            <li class="page-item disabled"><span class="page-link">First</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $roles->url(1) }}">First</a></li>
                        @endif

                        {{-- Previous Page Link --}}
                        @if ($roles->onFirstPage())
                            <li class="page-item disabled"><span class="page-link">« Previous</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $roles->previousPageUrl() }}" rel="prev">« Previous</a></li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($roles->getUrlRange(1, $roles->lastPage()) as $page => $url)
                            @if ($page == $roles->currentPage())
                                <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                            @else
                                <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($roles->hasMorePages())
                            <li class="page-item"><a class="page-link" href="{{ $roles->nextPageUrl() }}" rel="next">Next »</a></li>
                        @else
                            <li class="page-item disabled"><span class="page-link">Next »</span></li>
                        @endif

                        {{-- Last Page Link --}}
                        @if ($roles->currentPage() == $roles->lastPage())
                            <li class="page-item disabled"><span class="page-link">Last</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $roles->url($roles->lastPage()) }}">Last</a></li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- end row -->
</div>
<!-- container-fluid -->
@endsection
