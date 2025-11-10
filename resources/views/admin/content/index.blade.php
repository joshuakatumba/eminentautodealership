@extends('admin.layouts.app')

@section('title', 'Content Management - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title">Content Management</h4>
                        <p class="card-subtitle">Manage blog posts and content</p>
                    </div>
                    <div>
                        <a href="{{ route('admin.content.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add New Post
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(($blogPosts ?? collect())->count() > 0)
                        <div class="d-md-none mb-3 mobile-scroll-hint">
                            <i class="fas fa-hand-pointer me-2"></i>Swipe horizontally to view all columns
                        </div>
                        <div class="mobile-table-container">
                            <div class="mobile-scroll-indicator d-md-none"></div>
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Author</th>
                                        <th>Status</th>
                                        <th>Published Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($blogPosts as $post)
                                    <tr>
                                        <td>{{ $post->id }}</td>
                                        <td>
                                            @if($post->featured_image_url)
                                                <img src="{{ $post->featured_image_url }}" alt="Featured Image" 
                                                     class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center" 
                                                     style="width: 50px; height: 50px;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>{{ $post->title }}</td>
                                        <td>{{ $post->author->name ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $post->status === 'published' ? 'success' : ($post->status === 'draft' ? 'warning' : 'info') }}">
                                                {{ ucfirst($post->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $post->published_at ? \Carbon\Carbon::parse($post->published_at)->format('M d, Y') : 'Not Published' }}</td>
                                        <td>
                                            <div class="btn-group-mobile d-flex flex-nowrap gap-1">
                                                <a href="{{ route('admin.content.show', $post) }}" class="btn btn-sm btn-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.content.edit', $post) }}" class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.content.destroy', $post) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this post?');">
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
                            <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                            <h5>No Blog Posts</h5>
                            <p class="text-muted">No blog posts have been created yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
