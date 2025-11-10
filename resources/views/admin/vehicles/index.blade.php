@extends('admin.layouts.app')

@section('title', 'Vehicles')

@section('content')
<style>
    /* Remove vertical borders between table cells */
    .table > :not(caption) > * > * {
        border-bottom-width: 0;
        border-right: none;
    }
    /* Remove right border from all table cells */
    .table td, .table th {
        border-right: none !important;
    }
    /* Remove right border from the last cell */
    .table td:last-child, .table th:last-child {
        border-right: none !important;
    }
    /* Remove right border from table header cells */
    .table thead th {
        border-bottom-width: 1px;
        border-right: none;
    }
    /* Ensure table rows have a bottom border */
    .table > :not(:last-child) > :last-child > * {
        border-bottom-color: #dee2e6;
        border-bottom-width: 1px;
    }
    /* Add Vehicle button: rounded + compact on mobile */
    .btn-add-vehicle { border-radius: 0.5rem; }
    @media (max-width: 768px) {
        .btn-add-vehicle { padding: 0.35rem 0.6rem; font-size: 0.9rem; }
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title">Vehicles</h4>
                    </div>
                    <div>
                        <a href="{{ route('admin.vehicles.create') }}" class="btn btn-primary btn-add-vehicle">
                            <i class="fas fa-plus me-2"></i>Add Vehicle
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($vehicles->count() > 0)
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
                                }
                            </style>
                            <table class="table table-hover" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                        <tr>
                                            <th style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">ID</th>
                                            <th style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">Image</th>
                                            <th style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">Brand</th>
                                            <th style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">Model</th>
                                            <th style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">Registration</th>
                                            <th style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">Production Year</th>
                                            <th style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">Rating</th>
                                            <th style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">Discount</th>
                                            <th style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">Categories</th>
                                            <th style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">Status</th>
                                            <th style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">Created By</th>
                                            <th style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($vehicles as $vehicle)
                                        <tr>
                                            <td style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">{{ $vehicle->id }}</td>
                                            <td style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">
                                                @if($vehicle->primaryImage)
                                                    <img src="{{ asset('storage/' . $vehicle->primaryImage->image_path) }}" 
                                                         alt="{{ $vehicle->model }}" 
                                                         class="img-thumbnail" 
                                                         style="width: 50px; height: 50px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light d-flex align-items-center justify-content-center" 
                                                         style="width: 50px; height: 50px;">
                                                        <i class="fas fa-car text-muted"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">{{ $vehicle->brand->name }}</td>
                                            <td style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">{{ $vehicle->model }}</td>
                                            <td style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">{{ $vehicle->year }}</td>
                                            <td style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">{{ $vehicle->production_year ?? '-' }}</td>
                                            <td style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">
                                                @if($vehicle->star_rating > 0)
                                                    <div class="d-flex align-items-center">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            @if($i <= $vehicle->star_rating)
                                                                <i class="fas fa-star text-warning" style="font-size: 12px;"></i>
                                                            @else
                                                                <i class="far fa-star text-muted" style="font-size: 12px;"></i>
                                                            @endif
                                                        @endfor
                                                        <span class="ms-1 small">{{ $vehicle->star_rating }}/5</span>
                                                    </div>
                                                @else
                                                    <span class="text-muted small">No rating</span>
                                                @endif
                                            </td>
                                            <td style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">
                                                @if($vehicle->discount_percentage > 0 && $vehicle->isDiscountActive())
                                                    <span class="badge bg-danger">{{ $vehicle->discount_percentage }}% OFF</span>
                                                    <br>
                                                    <small class="text-muted">USD {{ number_format($vehicle->discounted_price, 2) }}</small>
                                                @else
                                                    <span class="text-muted small">No discount</span>
                                                @endif
                                            </td>
                                            <td style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">
                                                @if($vehicle->category)
                                                    <span class="badge bg-secondary">{{ $vehicle->category->name }}</span>
                                                @else
                                                    <span class="text-muted small">None</span>
                                                @endif
                                            </td>
                                            <td style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">
                                                <span class="badge {{ $vehicle->status === 'available' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($vehicle->status) }}</span>
                                            </td>
                                            <td style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">{{ optional($vehicle->creator)->name ?? 'System' }}</td>
                                            <td style="border: none !important; border-bottom: 1px solid #dee2e6 !important;">
                                                <div class="btn-group-mobile d-flex flex-nowrap gap-1">
                                                    <a href="{{ route('admin.vehicles.show', $vehicle) }}" class="btn btn-sm btn-info" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.vehicles.destroy', $vehicle) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this vehicle?');">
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
                            <i class="fas fa-car fa-3x text-muted mb-3"></i>
                            <h5>No Vehicles</h5>
                            <p class="text-muted">No vehicles have been added yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pagination -->
@if($vehicles->hasPages())
<div class="d-flex justify-content-center mt-3">
    {{ $vehicles->links() }}
</div>
@endif
@endsection
