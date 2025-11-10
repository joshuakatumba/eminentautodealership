@extends('admin.layouts.app')

@section('title', 'Customers - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title">Customer Management</h4>
                        <p class="card-subtitle">Manage customer accounts and information</p>
                    </div>
                    <div>
                        <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add New Customer
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(($customers ?? collect())->count() > 0)
                        <div class="d-md-none mb-3 mobile-scroll-hint">
                            <i class="fas fa-hand-pointer me-2"></i>Swipe horizontally to view all columns
                        </div>
                        <div class="mobile-table-container" style="overflow-x: auto; -webkit-overflow-scrolling: touch; -ms-overflow-style: -ms-autohiding-scrollbar;">
                            <style>
                                .mobile-table-container::-webkit-scrollbar {
                                    display: none;
                                }
                                .mobile-table-container {
                                    -ms-overflow-style: none;
                                    scrollbar-width: none;
                                }
                                .table {
                                    margin-bottom: 0;
                                    border-collapse: collapse;
                                    border-spacing: 0;
                                    width: 100%;
                                }
                                .table th, .table td {
                                    border: none !important;
                                    border-bottom: 1px solid #dee2e6 !important;
                                }
                            </style>
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Age</th>
                                        <th>District</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($customers as $customer)
                                    <tr>
                                        <td>{{ $customer->id }}</td>
                                        <td>{{ $customer->first_name }} {{ $customer->last_name }}</td>
                                        <td>{{ $customer->email }}</td>
                                        <td>{{ $customer->phone }}</td>
                                        <td>{{ $customer->age ?? 'N/A' }}</td>
                                        <td>{{ $customer->district ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $customer->status === 'active' ? 'success' : 'danger' }}">
                                                {{ ucfirst($customer->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $customer->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <div class="btn-group-mobile d-flex flex-nowrap gap-1">
                                                <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this customer?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <h5>No Customers</h5>
                            <p class="text-muted">No customers have been registered yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
