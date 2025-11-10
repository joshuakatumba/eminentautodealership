@extends('admin.layouts.app')

@section('title', 'Sales Management - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title">Sales Management</h4>
                        <p class="card-subtitle">Manage vehicle sales and transactions</p>
                    </div>
                    <div>
                        <a href="{{ route('admin.sales.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add New Sale
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(($sales ?? collect())->count() > 0)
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
                                    <th>Customer</th>
                                    <th>Vehicle</th>
                                    <th>Sales Person</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                                <tbody>
                                    @foreach($sales as $sale)
                                    <tr>
                                        <td>{{ $sale->id }}</td>
                                        <td>{{ optional($sale->customer)->full_name ?? optional($sale->customer)->name ?? 'N/A' }}</td>
                                        <td>
                                            @if($sale->vehicle)
                                                {{ $sale->vehicle->brand->name ?? $sale->vehicle->make ?? '' }} {{ $sale->vehicle->model ?? '' }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>{{ optional($sale->salesperson)->name ?? 'N/A' }}</td>
                                        <td>USD {{ number_format($sale->sale_price, 2) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $sale->status === 'completed' ? 'success' : ($sale->status === 'pending' ? 'warning' : 'info') }}">
                                                {{ ucfirst($sale->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $sale->sale_date ? \Carbon\Carbon::parse($sale->sale_date)->format('M d, Y') : 'N/A' }}</td>
                                        <td>
                                            <div class="btn-group-mobile d-flex flex-nowrap gap-1">
                                                <a href="{{ route('admin.sales.show', $sale) }}" class="btn btn-sm btn-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.sales.edit', $sale) }}" class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.sales.destroy', $sale) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this sale?');">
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
                            <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                            <h5>No Sales</h5>
                            <p class="text-muted">No sales have been recorded yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
