@extends('admin.layouts.app')

@section('title', 'Hero Sliders')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Hero Sliders</h4>
                    <a href="{{ route('admin.hero-sliders.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Slider
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Subtitle</th>
                                    <th>Status</th>
                                    <th>Order</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="sortable">
                                @forelse($sliders as $slider)
                                    <tr data-id="{{ $slider->id }}">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            @if($slider->image)
                                                <img src="{{ asset('storage/' . $slider->image) }}" alt="{{ $slider->title }}" style="width: 100px; height: auto;">
                                            @else
                                                <span class="text-muted">No image</span>
                                            @endif
                                        </td>
                                        <td>{{ $slider->title }}</td>
                                        <td>{{ $slider->subtitle ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $slider->is_active ? 'success' : 'secondary' }}">
                                                {{ $slider->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>{{ $slider->order_column }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('admin.hero-sliders.edit', $slider) }}" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.hero-sliders.destroy', $slider) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this slider?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No sliders found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
    $(function() {
        $('#sortable').sortable({
            update: function(event, ui) {
                const itemIds = [];
                $('#sortable tr').each(function() {
                    itemIds.push($(this).data('id'));
                });

                $.ajax({
                    url: '{{ route("admin.hero-sliders.reorder") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        items: itemIds
                    },
                    success: function(response) {
                        if (response.success) {
                            // Optionally show a success message
                            console.log('Order updated successfully');
                        }
                    },
                    error: function(xhr) {
                        console.error('Error updating order:', xhr.responseText);
                    }
                });
            }
        });
        $('#sortable').disableSelection();
    });
</script>
@endpush

@endsection
