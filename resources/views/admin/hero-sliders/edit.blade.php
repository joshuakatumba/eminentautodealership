@extends('admin.layouts.app')

@section('title', 'Edit Hero Slider')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Hero Slider</h4>
                    <a href="{{ route('admin.hero-sliders.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Sliders
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.hero-sliders.update', $heroSlider) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">Slider Content</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $heroSlider->title) }}" required>
                                            @error('title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="subtitle" class="form-label">Subtitle</label>
                                            <input type="text" class="form-control @error('subtitle') is-invalid @enderror" id="subtitle" name="subtitle" value="{{ old('subtitle', $heroSlider->subtitle) }}">
                                            @error('subtitle')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="description" class="form-label">Description</label>
                                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $heroSlider->description) }}</textarea>
                                            @error('description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="button_text" class="form-label">Button Text <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control @error('button_text') is-invalid @enderror" id="button_text" name="button_text" value="{{ old('button_text', $heroSlider->button_text) }}" required>
                                                    @error('button_text')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="button_link" class="form-label">Button Link <span class="text-danger">*</span></label>
                                                    <select class="form-select @error('button_link') is-invalid @enderror" id="button_link" name="button_link" required>
                                                        <option value="">-- Select a page --</option>
                                                        @foreach(config('slider_links') as $key => $link)
                                                            <option value="{{ $link['url'] }}" {{ (old('button_link', $heroSlider->button_link) == $link['url']) ? 'selected' : '' }}>
                                                                {{ $link['name'] }} ({{ $link['url'] }})
                                                            </option>
                                                        @endforeach
                                                        <option value="custom" {{ old('button_link_type') == 'custom' || !in_array($heroSlider->button_link, array_column(config('slider_links'), 'url')) ? 'selected' : '' }}>Custom URL</option>
                                                    </select>
                                                    @error('button_link')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="mb-3" id="custom_link_container" style="{{ !in_array($heroSlider->button_link, array_column(config('slider_links'), 'url')) ? 'display: block;' : 'display: none;' }}">
                                                    <label for="custom_link" class="form-label">Custom URL</label>
                                                    <input type="text" class="form-control @error('custom_link') is-invalid @enderror" id="custom_link" name="custom_link" value="{{ !in_array($heroSlider->button_link, array_column(config('slider_links'), 'url')) ? $heroSlider->button_link : old('custom_link') }}" placeholder="Enter custom URL">
                                                    @error('custom_link')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="price" class="form-label">Price (USD)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">USD</span>
                                                        <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $heroSlider->price) }}" placeholder="e.g. 25000000" min="0" step="1000">
                                                    </div>
                                                    @error('price')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="price_description" class="form-label">Price Description</label>
                                                    <input type="text" class="form-control @error('price_description') is-invalid @enderror" id="price_description" name="price_description" value="{{ old('price_description', $heroSlider->price_description) }}" placeholder="e.g. Starting from">
                                                    @error('price_description')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Features (One per line)</label>
                                            <div id="features-container">
                                                @php
                                                    $features = old('features', $heroSlider->features ? (is_array($heroSlider->features) ? $heroSlider->features : json_decode($heroSlider->features, true)) : ['']);
                                                    $features = is_array($features) ? $features : [$features];
                                                @endphp
                                                @foreach($features as $index => $feature)
                                                    <div class="input-group mb-2">
                                                        <input type="text" name="features[]" class="form-control" value="{{ $feature }}" placeholder="Feature {{ $index + 1 }}">
                                                        <button type="button" class="btn btn-outline-danger remove-feature"><i class="fas fa-times"></i></button>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <button type="button" id="add-feature" class="btn btn-sm btn-outline-primary mt-2">
                                                <i class="fas fa-plus"></i> Add Feature
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">Slider Media</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="image" class="form-label">Slider Image</label>
                                            <div class="image-preview mb-2">
                                                <img id="image-preview" src="{{ $heroSlider->image ? asset('storage/' . $heroSlider->image) : asset('assets/images/placeholder.jpg') }}" class="img-fluid" style="max-height: 200px;">
                                            </div>
                                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                                            <div class="form-text">Leave empty to keep current image. Recommended size: 1920x800px. Max file size: 10MB</div>
                                            @error('image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="card mt-4">
                                    <div class="card-header">
                                        <h5 class="card-title">Appearance</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="background_color" class="form-label">Background Color <span class="text-danger">*</span></label>
                                            <input type="color" class="form-control form-control-color @error('background_color') is-invalid @enderror" id="background_color" name="background_color" value="{{ old('background_color', $heroSlider->background_color) }}" required>
                                            @error('background_color')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="text_color" class="form-label">Text Color <span class="text-danger">*</span></label>
                                            <input type="color" class="form-control form-control-color @error('text_color') is-invalid @enderror" id="text_color" name="text_color" value="{{ old('text_color', $heroSlider->text_color) }}" required>
                                            @error('text_color')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="card mt-4">
                                    <div class="card-header">
                                        <h5 class="card-title">Settings</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', $heroSlider->is_active) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_active">Active</label>
                                        </div>

                                        <div class="mb-3">
                                            <label for="sort_order" class="form-label">Sort Order</label>
                                            <input type="number" class="form-control @error('sort_order') is-invalid @enderror" id="sort_order" name="sort_order" value="{{ old('sort_order', $heroSlider->sort_order) }}" min="0">
                                            @error('sort_order')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Lower numbers display first</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Slider
                            </button>
                            <a href="{{ route('admin.hero-sliders.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Handle custom link visibility
    document.addEventListener('DOMContentLoaded', function() {
        const linkSelect = document.getElementById('button_link');
        const customLinkContainer = document.getElementById('custom_link_container');
        const customLinkInput = document.getElementById('custom_link');

        function toggleCustomLink() {
            if (linkSelect.value === 'custom') {
                customLinkContainer.style.display = 'block';
                customLinkInput.required = true;
            } else {
                customLinkContainer.style.display = 'none';
                customLinkInput.required = false;
            }
        }

        // Initial check
        toggleCustomLink();

        // On change
        linkSelect.addEventListener('change', toggleCustomLink);
    });

    // Image preview
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('image-preview').src = event.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    // Add/remove feature fields
    document.getElementById('add-feature').addEventListener('click', function() {
        const container = document.getElementById('features-container');
        const count = container.children.length + 1;
        const div = document.createElement('div');
        div.className = 'input-group mb-2';
        div.innerHTML = `
            <input type="text" name="features[]" class="form-control" placeholder="Feature ${count}">
            <button type="button" class="btn btn-outline-danger remove-feature"><i class="fas fa-times"></i></button>
        `;
        container.appendChild(div);
    });

    // Remove feature field
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-feature') || e.target.closest('.remove-feature')) {
            const button = e.target.classList.contains('remove-feature') ? e.target : e.target.closest('.remove-feature');
            if (document.querySelectorAll('.remove-feature').length > 1) {
                button.closest('.input-group').remove();
            }
        }
    });
</script>
@endpush
