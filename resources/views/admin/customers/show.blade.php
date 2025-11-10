@extends('admin.layouts.app')

@section('title', 'Customer Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Customer Details: {{ $customer->first_name }} {{ $customer->last_name }}</h4>
                    <div class="d-inline-flex align-items-center gap-2 flex-nowrap text-nowrap">
                        <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <style>
                        .table td { white-space: normal; word-break: break-word; }
                        .card-body { overflow: visible; }
                        /* Gentle rounding to match sales buttons */
                        .card-header .btn { border-radius: 0.6rem; }
                    </style>
                    <div class="d-sm-none mb-2 responsive-scroll-hint">Swipe horizontally to view all fields</div>
                    <div class="row gx-2">
                        <div class="col-12">
                            <div class="row gx-2">
                                <div class="col-md-6 px-1">
                                    <h5 class="mb-3">Personal Information</h5>
                                    <table class="table table-borderless table-sm mb-0 w-100">
                                        <tr>
                                            <td><strong>Full Name:</strong></td>
                                            <td>{{ $customer->first_name }} {{ $customer->last_name }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Email:</strong></td>
                                            <td>{{ $customer->email }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Phone:</strong></td>
                                            <td>{{ $customer->phone }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Age:</strong></td>
                                            <td>{{ $customer->age ?? 'Not provided' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status:</strong></td>
                                            <td>
                                                <span class="badge bg-{{ $customer->status === 'active' ? 'success' : 'danger' }}">
                                                    {{ ucfirst($customer->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Driver's License:</strong></td>
                                            <td>{{ $customer->driver_license_number ?? 'Not provided' }}</td>
                                        </tr>
                                    </table>
                                </div>
                                
                                
                            </div>
                            
                            
                        </div>
                        
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
