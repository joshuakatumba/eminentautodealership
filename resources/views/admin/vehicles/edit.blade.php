@extends('admin.layouts.app')

@section('title', 'Edit Vehicle')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Edit Vehicle: {{ $vehicle->brand->name }} {{ $vehicle->model }}</h4>
                    <a href="{{ route('admin.vehicles.index') }}" class="btn btn-secondary btn-sm edit-back-btn">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <form id="vehicleForm" action="{{ route('admin.vehicles.update', $vehicle) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="mb-3">Basic Information</h5>
                                
                                <div class="mb-3">
                                    <label for="category_id" class="form-label">Category</label>
                                    <select class="form-select @error('category_id') is-invalid @enderror" 
                                            id="category_id" name="category_id" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" 
                                                {{ old('category_id', $vehicle->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="brand_id" class="form-label">Brand & Model</label>
                                    <div class="dropdown-container">
                                        <div class="nested-dropdown" id="brandDropdown">
                                            <div class="dropdown-trigger" id="brandTrigger">
                                                <span id="selectedBrandText">{{ $vehicle->brand->name }} - {{ $vehicle->model }}</span>
                                                <i class="fas fa-chevron-down"></i>
                                            </div>
                                            <div class="dropdown-menu" id="brandMenu">
                                                @php
                                                    $brandModelsData = [
                                                        'TOYOTA' => ['Auris', 'Aqua', 'Alphard', 'Axio', 'C-HR', 'Crown', 'Esquire', 'Fielder', 'Harrier', 'Hiace Van', 'Hiace Commuter', 'Highlander', 'Isis', 'Ist', 'Land Cruiser Prado', 'Mark X', 'Noah', 'Passo Sete', 'Premio', 'Prius', 'Probox', 'Raum', 'RAV4', 'Rumion', 'Rush', 'Sienta', 'Succeed', 'Vanguard', 'Vellfire', 'Vitz', 'Voxy', 'Wish'],
                                                        'HONDA' => ['Accord', 'Civic', 'CR-V', 'Fit Hybrid', 'Freed', 'Insight', 'Stepwagon'],
                                                        'FORD' => ['Everest', 'Explorer', 'Mustang', 'Ranger'],
                                                        'BMW' => ['1 Series', '2 Series', '3 Series', '4 Series', '5 Series', '6 Series', '7 Series', 'X1', 'X2', 'X3', 'X4', 'X5', 'X6', 'X7', 'Mini'],
                                                        'MERCEDES-BENZ' => ['A-Class', 'Actros', 'AMG', 'AXOR', 'CLA Class', 'CLE Class', 'E Class', 'GLA Class', 'GLE Class'],
                                                        'NISSAN' => ['Dualis', 'Fuga', 'Juke', 'Lafesta', 'Leaf', 'Murano', 'Note', 'NV100 Van', 'NV200 Vanette', 'Serena', 'Skyline', 'Teana', 'Tiida', 'X-Trail'],
                                                        'HYUNDAI' => ['Accent', 'Elantra', 'i10', 'i20', 'i30', 'Ioniq', 'Kona', 'Santa Fe', 'Sonata', 'Tucson', 'Venue'],
                                                        'KIA' => ['Sportage', 'Stinger', 'Selton', 'Ray', 'Morning', 'Mohave', 'K8', 'K9', 'K7', 'K5', 'K3', 'Carnival', 'Sorento'],
                                                        'SUBARU' => ['Exiga', 'Forester', 'Impreza Sports', 'Impreza G4', 'Impreza XV', 'Legacy B4', 'Outback', 'Trezia', 'WRX', 'Levorg', 'BRZ'],
                                                        'MAZDA' => ['Atenza', 'Axela', 'Bante', 'CX-30', 'CX-60', 'CX-3', 'CX-5', 'CX-8', 'Premacy', 'Verisa'],
                                                        'MITSUBISHI' => ['Canter Truck', 'Delica D5', 'Fighter', 'Super Great', 'RVR', 'Pajero Sport', 'Outlander', 'Mirage'],
                                                        'SUZUKI' => ['Alto', 'Carry Truck', 'Escudo', 'Jimny', 'Swift', 'Swift Sport'],
                                                        'ISUZU' => ['Elf Truck'],
                                                        'LEXUS' => ['RX', 'LC500', 'ES'],
                                                        'LAND ROVER' => ['Defender', 'Discovery', 'Discovery Sport', 'Range Rover', 'Range Rover Evoque', 'Range Rover Evoque Convertible', 'Range Rover Sport', 'Range Rover Velar', 'Range Rover Vogue'],
                                                        'AUDI' => ['A1', 'A3', 'A4 Avant', 'A6', 'A7', 'A8', 'Q2', 'Q3', 'Q5', 'Q7', 'Q8'],
                                                        'VOLVO' => ['XC90', 'XC60', 'XC40', 'V90', 'V70', 'V60', 'V40', 'XE'],
                                                        'VOLKSWAGEN' => ['Beetle', 'Golf GTI', 'Golf', 'Variant', 'Jetta', 'Passat', 'Tiguan', 'Touareg', 'Up'],
                                                    ];
                                                @endphp
                                                @foreach($brands as $brand)
                                                    @php
                                                        // Normalize brand name: trim spaces and convert to uppercase for matching
                                                        $normalizedBrandName = strtoupper(trim($brand->name));
                                                        $hasModels = isset($brandModelsData[$normalizedBrandName]);
                                                        $models = $hasModels ? $brandModelsData[$normalizedBrandName] : [];
                                                    @endphp
                                                    <div class="dropdown-item has-submenu" data-brand-id="{{ $brand->id }}" data-brand-name="{{ $brand->name }}">
                                                        <span>{{ $brand->name }}</span>
                                                        <i class="fas fa-chevron-right"></i>
                                                        <div class="submenu">
                                                            @if($hasModels && count($models) > 0)
                                                                @foreach($models as $model)
                                                                    <div class="submenu-item" data-value="{{ $model }}">{{ $model }}</div>
                                                                @endforeach
                                                            @else
                                                                <div class="submenu-item" data-value="" style="color: #6c757d; font-style: italic;">No models configured</div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        <input type="hidden" id="brand_id" name="brand_id" value="{{ old('brand_id', $vehicle->brand_id) }}" required>
                                        <input type="hidden" id="selected_model" name="selected_model" value="{{ old('selected_model', $vehicle->model) }}">
                                    </div>
                                    @error('brand_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="year" class="form-label">Registration</label>
                                    <input type="number" class="form-control @error('year') is-invalid @enderror" 
                                           id="year" name="year" value="{{ old('year', $vehicle->year) }}" 
                                           min="1900" max="{{ date('Y') + 1 }}" required>
                                    @error('year')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="production_year" class="form-label">Production Year</label>
                                    <input type="number" class="form-control @error('production_year') is-invalid @enderror" 
                                           id="production_year" name="production_year" value="{{ old('production_year', $vehicle->production_year) }}" 
                                           min="1900" max="{{ date('Y') + 1 }}">
                                    @error('production_year')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="vin_number" class="form-label">VIN Number</label>
                                    <input type="text" class="form-control @error('vin_number') is-invalid @enderror" 
                                           id="vin_number" name="vin_number" value="{{ old('vin_number', $vehicle->vin_number) }}" 
                                           maxlength="17" required>
                                    @error('vin_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <h5 class="mb-3">Specifications</h5>
                                
                                <div class="mb-3">
                                    <label for="mileage" class="form-label">Mileage</label>
                                    <input type="number" class="form-control @error('mileage') is-invalid @enderror" 
                                           id="mileage" name="mileage" value="{{ old('mileage', $vehicle->mileage) }}" 
                                           min="0" required>
                                    @error('mileage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="engine_size" class="form-label">Engine Size</label>
                                    <input type="text" class="form-control @error('engine_size') is-invalid @enderror" 
                                           id="engine_size" name="engine_size" value="{{ old('engine_size', $vehicle->engine_size) }}">
                                    @error('engine_size')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="fuel_type" class="form-label">Fuel Type</label>
                                    <select class="form-select @error('fuel_type') is-invalid @enderror" 
                                            id="fuel_type" name="fuel_type" required>
                                        <option value="petrol" {{ old('fuel_type', $vehicle->fuel_type) == 'petrol' ? 'selected' : '' }}>Petrol</option>
                                        <option value="diesel" {{ old('fuel_type', $vehicle->fuel_type) == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                        <option value="electric" {{ old('fuel_type', $vehicle->fuel_type) == 'electric' ? 'selected' : '' }}>Electric</option>
                                        <option value="hybrid" {{ old('fuel_type', $vehicle->fuel_type) == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                    </select>
                                    @error('fuel_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="transmission" class="form-label">Transmission</label>
                                    <select class="form-select @error('transmission') is-invalid @enderror" 
                                            id="transmission" name="transmission" required>
                                        <option value="">Select Transmission</option>
                                        <option value="automatic" {{ old('transmission', $vehicle->transmission) == 'automatic' ? 'selected' : '' }}>Automatic</option>
                                        <option value="manual" {{ old('transmission', $vehicle->transmission) == 'manual' ? 'selected' : '' }}>Manual</option>
                                        <option value="cvt" {{ old('transmission', $vehicle->transmission) == 'cvt' ? 'selected' : '' }}>CVT</option>
                                    </select>
                                    @error('transmission')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="mb-3">Pricing</h5>
                                
                                <div class="mb-3">
                                    <label for="price" class="form-label">Price</label>
                                    <div class="input-group">
                                        <span class="input-group-text">USD</span>
                                        <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" 
                                               id="price" name="price" value="{{ old('price', $vehicle->price) }}" min="0" required>
                                    </div>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="sale_price" class="form-label">Sale Price (Optional)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">USD</span>
                                        <input type="number" step="0.01" class="form-control @error('sale_price') is-invalid @enderror" 
                                               id="sale_price" name="sale_price" value="{{ old('sale_price', $vehicle->sale_price) }}" min="0">
                                    </div>
                                    @error('sale_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <h5 class="mb-3">Appearance & Status</h5>
                                
                                <div class="mb-3">
                                    <label for="color" class="form-label">Color</label>
                                    <input type="text" class="form-control @error('color') is-invalid @enderror" 
                                           id="color" name="color" value="{{ old('color', $vehicle->color) }}" required>
                                    @error('color')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="interior_color" class="form-label">Interior Color</label>
                                    <input type="text" class="form-control @error('interior_color') is-invalid @enderror" 
                                           id="interior_color" name="interior_color" value="{{ old('interior_color', $vehicle->interior_color) }}">
                                    @error('interior_color')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select @error('status') is-invalid @enderror" 
                                            id="status" name="status" required>
                                        <option value="available" {{ old('status', $vehicle->status) == 'available' ? 'selected' : '' }}>Available</option>
                                        <option value="sold" {{ old('status', $vehicle->status) == 'sold' ? 'selected' : '' }}>Sold</option>
                                        <option value="reserved" {{ old('status', $vehicle->status) == 'reserved' ? 'selected' : '' }}>Reserved</option>
                                        <option value="booked" {{ old('status', $vehicle->status) == 'booked' ? 'selected' : '' }}>Booked</option>
                                        <option value="out_of_stock" {{ old('status', $vehicle->status) == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                                        <option value="maintenance" {{ old('status', $vehicle->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_featured" 
                                               name="is_featured" value="1" {{ old('is_featured', $vehicle->is_featured) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_featured">
                                            Featured Vehicle
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="mb-3">Rating & Discount</h5>
                                
                                <div class="mb-3">
                                    <label for="star_rating" class="form-label">Star Rating</label>
                                    <select class="form-select @error('star_rating') is-invalid @enderror" 
                                            id="star_rating" name="star_rating">
                                        <option value="0" {{ old('star_rating', $vehicle->star_rating) == 0 ? 'selected' : '' }}>No Rating</option>
                                        <option value="1" {{ old('star_rating', $vehicle->star_rating) == 1 ? 'selected' : '' }}>1 Star</option>
                                        <option value="2" {{ old('star_rating', $vehicle->star_rating) == 2 ? 'selected' : '' }}>2 Stars</option>
                                        <option value="3" {{ old('star_rating', $vehicle->star_rating) == 3 ? 'selected' : '' }}>3 Stars</option>
                                        <option value="4" {{ old('star_rating', $vehicle->star_rating) == 4 ? 'selected' : '' }}>4 Stars</option>
                                        <option value="5" {{ old('star_rating', $vehicle->star_rating) == 5 ? 'selected' : '' }}>5 Stars</option>
                                    </select>
                                    @error('star_rating')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="discount_percentage" class="form-label">Discount Percentage</label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" class="form-control @error('discount_percentage') is-invalid @enderror" 
                                               id="discount_percentage" name="discount_percentage" 
                                               value="{{ old('discount_percentage', $vehicle->discount_percentage) }}" 
                                               min="0" max="100">
                                        <span class="input-group-text">%</span>
                                    </div>
                                    @error('discount_percentage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="discount_start_date" class="form-label">Discount Start Date</label>
                                    <input type="date" class="form-control @error('discount_start_date') is-invalid @enderror" 
                                           id="discount_start_date" name="discount_start_date" 
                                           value="{{ old('discount_start_date', $vehicle->discount_start_date) }}">
                                    @error('discount_start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="discount_end_date" class="form-label">Discount End Date</label>
                                    <input type="date" class="form-control @error('discount_end_date') is-invalid @enderror" 
                                           id="discount_end_date" name="discount_end_date" 
                                           value="{{ old('discount_end_date', $vehicle->discount_end_date) }}">
                                    @error('discount_end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <h5 class="mb-3">Categorization</h5>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_new_arrival" 
                                               name="is_new_arrival" value="1" {{ old('is_new_arrival', $vehicle->is_new_arrival) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_new_arrival">
                                            New Arrival
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_best_seller" 
                                               name="is_best_seller" value="1" {{ old('is_best_seller', $vehicle->is_best_seller) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_best_seller">
                                            Best Seller
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_trending" 
                                               name="is_trending" value="1" {{ old('is_trending', $vehicle->is_trending) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_trending">
                                            Trending
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_special_offer" 
                                               name="is_special_offer" value="1" {{ old('is_special_offer', $vehicle->is_special_offer) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_special_offer">
                                            Special Offer
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <h5 class="mb-3">Images</h5>
                                
                                @if($vehicle->images->count() > 0)
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label mb-0">Current Images</label>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-outline-secondary" id="reorderImages">
                                                <i class="fas fa-sort"></i> Reorder
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row" id="imageGrid">
                                        @foreach($vehicle->images as $image)
                                        <div class="col-md-3 mb-3 image-item" data-image-id="{{ $image->id }}" draggable="true">
                                            <div class="card">
                                                <div class="image-preview position-relative">
                                                    <img src="{{ $image->image_url }}" class="card-img-top" alt="Vehicle Image">
                                                    <div class="image-overlay">
                                                        <div class="image-actions">
                                                            @if($image->is_primary)
                                                                <span class="badge bg-success position-absolute top-0 start-0 m-2">Primary</span>
                                                                <button type="submit" form="delete-image-{{ $image->id }}" class="btn btn-sm btn-outline-danger w-100" onclick="return confirm('Delete this image? This cannot be undone.');">Delete</button>
                                                            @else
                                                                <button type="submit" form="set-primary-{{ $image->id }}" class="btn btn-sm btn-outline-primary w-100">Set Primary</button>
                                                                <button type="submit" form="delete-image-{{ $image->id }}" class="btn btn-sm btn-outline-danger w-100" onclick="return confirm('Delete this image? This cannot be undone.');">Delete</button>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-body p-2">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <small class="text-muted">Image {{ $loop->iteration }}</small>
                                                        <div class="image-order-badge">{{ $loop->iteration }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                                
                                <div class="mb-3">
                                    <label for="images" class="form-label">Add New Images</label>
                                    <input type="file" class="form-control @error('images') is-invalid @enderror" 
                                           id="images" name="images[]" multiple accept="image/*">
                                    <div class="form-text">
                                        Select multiple images (JPEG, PNG, JPG, GIF, WEBP) to add to the existing ones. Maximum file size: 10MB per image.
                                    </div>
                                    @error('images')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <h5 class="mb-3">Description</h5>
                                
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="4">{{ old('description', $vehicle->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-sm edit-update-btn">
                                <i class="fas fa-save"></i> Update Vehicle
                            </button>
                        </div>
                    </form>

                    <!-- Hidden forms for image actions (placed outside the update form to avoid nesting) -->
                    @if($vehicle->images->count() > 0)
                        <div style="display:none;">
                            @foreach($vehicle->images as $image)
                                <form id="set-primary-{{ $image->id }}" method="POST" action="{{ route('admin.vehicles.images.primary', [$vehicle->id, $image->id]) }}">
                                    @csrf
                                </form>
                                <form id="delete-image-{{ $image->id }}" method="POST" action="{{ route('admin.vehicles.images.delete', [$vehicle->id, $image->id]) }}">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
/* Prevent horizontal overflow on mobile */
.card-body { overflow-x: hidden; }
html, body { max-width: 100%; overflow-x: hidden; }

/* Mobile rounded buttons for edit page actions */
@media (max-width: 576px) {
    .edit-back-btn,
    .edit-update-btn { border-radius: 50rem; }
}

/* Admin Image Management Styles */
.image-preview {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.image-item:hover .image-overlay {
    opacity: 1;
}

.image-actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
    align-items: center;
}

.image-action-form {
    width: 100%;
}

.image-action-form + .image-action-form {
    margin-top: 0;
}

.image-order-badge {
    background: #007bff;
    color: white;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: bold;
}

/* Reorder Mode Styles */
.reorder-mode .image-item {
    cursor: grab;
    transition: transform 0.2s ease;
}

.reorder-mode .image-item:hover {
    transform: scale(1.02);
}

.reorder-mode .image-item.dragging {
    cursor: grabbing;
    opacity: 0.5;
    transform: rotate(5deg);
}

.reorder-mode .image-overlay {
    display: none;
}

/* Quick View Preview Styles */
#adminQuickViewContent .quick-view-slideshow {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 15px;
    background: #f8f9fa;
}

#adminQuickViewContent .slideshow-wrapper {
    height: 300px;
}

#adminQuickViewContent .thumbnail {
    width: 60px;
    height: 45px;
}

#adminQuickViewContent .product-info {
    background: white;
    padding: 20px;
    border-radius: 10px;
    border: 1px solid #e9ecef;
}

/* Nested Dropdown Styles */
.dropdown-container {
    position: relative;
    width: 100%;
}

.nested-dropdown {
    position: relative;
    width: 100%;
}

.dropdown-trigger {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.5;
    color: #212529;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    cursor: pointer;
}

.dropdown-trigger:hover {
    border-color: #86b7fe;
    outline: 0;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.dropdown-trigger i {
    transition: transform 0.3s ease;
}

.dropdown-trigger.active i {
    transform: rotate(180deg);
}

.dropdown-menu {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    z-index: 1000;
    display: none;
    min-width: 100%;
    max-height: 300px;
    overflow-y: auto;
    padding: 0.5rem 0;
    margin: 0;
    font-size: 1rem;
    color: #212529;
    text-align: left;
    list-style: none;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid rgba(0, 0, 0, 0.15);
    border-radius: 0.375rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.175);
}

.dropdown-menu.show {
    display: block;
}

.dropdown-item {
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    padding: 0.25rem 1rem;
    clear: both;
    font-weight: 400;
    color: #212529;
    text-align: inherit;
    text-decoration: none;
    white-space: nowrap;
    background-color: transparent;
    border: 0;
    cursor: pointer;
    transition: background-color 0.15s ease-in-out;
}

.dropdown-item:hover {
    color: #1e2125;
    background-color: #e9ecef;
}

.dropdown-item.has-submenu:hover {
    background-color: #f8f9fa;
}

.dropdown-item.has-submenu i {
    font-size: 0.875rem;
    transition: transform 0.3s ease;
}

.dropdown-item.has-submenu:hover i {
    transform: translateX(2px);
}

.submenu {
    position: absolute;
    top: 0;
    left: 100%;
    z-index: 1001;
    display: none;
    min-width: 200px;
    max-height: 300px;
    overflow-y: auto;
    padding: 0.5rem 0;
    margin: 0;
    font-size: 0.875rem;
    color: #212529;
    text-align: left;
    list-style: none;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid rgba(0, 0, 0, 0.15);
    border-radius: 0.375rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.175);
}

.submenu.show {
    display: block;
}

.submenu-item {
    display: block;
    width: 100%;
    padding: 0.25rem 1rem;
    clear: both;
    font-weight: 400;
    color: #212529;
    text-align: inherit;
    text-decoration: none;
    white-space: nowrap;
    background-color: transparent;
    border: 0;
    cursor: pointer;
    transition: background-color 0.15s ease-in-out;
}

.submenu-item:hover {
    color: #1e2125;
    background-color: #e9ecef;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .dropdown-menu,
    .submenu {
        max-width: 100vw;
        width: 100%;
    }
    .submenu {
        position: static;
        box-shadow: none;
        border: none;
        border-top: 1px solid #dee2e6;
        border-radius: 0;
    }
}
</style>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
<script>
// Nested Dropdown Functionality
document.addEventListener('DOMContentLoaded', function() {
    const brandTrigger = document.getElementById('brandTrigger');
    const brandMenu = document.getElementById('brandMenu');
    const selectedBrandText = document.getElementById('selectedBrandText');
    const brandIdInput = document.getElementById('brand_id');
    const selectedModelInput = document.getElementById('selected_model');

    // Toggle main dropdown
    brandTrigger.addEventListener('click', function(e) {
        e.stopPropagation();
        brandMenu.classList.toggle('show');
        brandTrigger.classList.toggle('active');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!brandTrigger.contains(e.target) && !brandMenu.contains(e.target)) {
            brandMenu.classList.remove('show');
            brandTrigger.classList.remove('active');
        }
    });

    // Handle brand item hover for submenu
    const brandItems = document.querySelectorAll('.dropdown-item.has-submenu');
    brandItems.forEach(item => {
        const submenu = item.querySelector('.submenu');

        item.addEventListener('mouseenter', function() {
            // Close other submenus
            brandItems.forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.querySelector('.submenu').classList.remove('show');
                }
            });
            submenu.classList.add('show');
        });

        item.addEventListener('mouseleave', function() {
            submenu.classList.remove('show');
        });
    });

    // Handle submenu item selection
    const submenuItems = document.querySelectorAll('.submenu-item');
submenuItems.forEach(item => {
    item.addEventListener('click', function(e) {
        e.stopPropagation();

        const selectedValue = this.getAttribute('data-value');
        
        // Only proceed if a valid model is selected
        if (selectedValue && selectedValue.trim() !== '') {
            const parentItem = this.closest('.dropdown-item.has-submenu');
            const brandId = parentItem.getAttribute('data-brand-id');
            const brandName = parentItem.getAttribute('data-brand-name');

            // Update display text with brand and model
            selectedBrandText.textContent = `${brandName} - ${selectedValue}`;

            // Update hidden inputs
            brandIdInput.value = brandId;
            selectedModelInput.value = selectedValue;

            // Close dropdowns
            brandMenu.classList.remove('show');
            brandTrigger.classList.remove('active');
            parentItem.querySelector('.submenu').classList.remove('show');
        }
    });
});

// Initialize form on page load (guarded for elements that may not exist)
document.addEventListener('DOMContentLoaded', function() {
    const brandSelect = document.getElementById('brand_id');
    if (brandSelect && brandSelect.value) {
        try {
            brandSelect.dispatchEvent(new Event('change'));
        } catch (e) {}
    }
});

// Image Cropper Variables
let cropper;
let currentFileIndex = 0;
let croppedImages = [];
let originalFiles = [];

// Image Cropper Functionality
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('images');
    const cropperModal = new bootstrap.Modal(document.getElementById('imageCropperModal'));
    const cropperImage = document.getElementById('cropperImage');
    const aspectRatioSelect = document.getElementById('aspectRatio');
    const rotateLeftBtn = document.getElementById('rotateLeft');
    const rotateRightBtn = document.getElementById('rotateRight');
    const resetCropBtn = document.getElementById('resetCrop');
    const cropImageBtn = document.getElementById('cropImage');
    const previewContainer = document.getElementById('previewContainer');
    const croppedImagesPreview = document.getElementById('croppedImagesPreview');

    fileInput.addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        if (files.length > 0) {
            originalFiles = files;
            currentFileIndex = 0;
            processNextImage();
        }
    });

    function processNextImage() {
        if (currentFileIndex >= originalFiles.length) {
            // All images processed, show preview
            showCroppedImagesPreview();
            return;
        }

        const file = originalFiles[currentFileIndex];
        const reader = new FileReader();
        
        reader.onload = function(e) {
            cropperImage.src = e.target.result;
            cropperModal.show();
            
            // Initialize cropper after modal is shown
            setTimeout(() => {
                initCropper();
            }, 300);
        };
        
        reader.readAsDataURL(file);
    }

    // Initialize cropper
    function initCropper() {
        if (cropper) {
            cropper.destroy();
        }

        cropper = new Cropper(cropperImage, {
            aspectRatio: parseFloat(aspectRatioSelect.value) || NaN,
            viewMode: 2,
            dragMode: 'move',
            autoCropArea: 1,
            restore: false,
            guides: true,
            center: true,
            highlight: false,
            cropBoxMovable: true,
            cropBoxResizable: true,
            toggleDragModeOnDblclick: false,
            preview: '.preview'
        });
    }

    aspectRatioSelect.addEventListener('change', function() {
        if (cropper) {
            cropper.setAspectRatio(parseFloat(this.value) || NaN);
        }
    });

    rotateLeftBtn.addEventListener('click', function() {
        if (cropper) {
            cropper.rotate(-90);
        }
    });

    rotateRightBtn.addEventListener('click', function() {
        if (cropper) {
            cropper.rotate(90);
        }
    });

    resetCropBtn.addEventListener('click', function() {
        if (cropper) {
            cropper.reset();
        }
    });

    cropImageBtn.addEventListener('click', function() {
        if (cropper) {
            const canvas = cropper.getCroppedCanvas({
                width: 800,
                height: 600,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high'
            });

            canvas.toBlob(function(blob) {
                // Create a new file from the cropped blob
                const croppedFile = new File([blob], originalFiles[currentFileIndex].name, {
                    type: originalFiles[currentFileIndex].type,
                    lastModified: Date.now()
                });

                croppedImages.push({
                    file: croppedFile,
                    originalIndex: currentFileIndex
                });

                cropperModal.hide();
                currentFileIndex++;
                
                // Process next image
                setTimeout(() => {
                    processNextImage();
                }, 500);
            }, originalFiles[currentFileIndex].type, 0.9);
        }
    });

    function showCroppedImagesPreview() {
        previewContainer.innerHTML = '';
        
        croppedImages.forEach((item, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewItem = document.createElement('div');
                previewItem.className = 'col-md-2 preview-item';
                previewItem.innerHTML = `
                    <img src="${e.target.result}" alt="Cropped image ${index + 1}">
                    <button type="button" class="remove-image" onclick="removeCroppedImage(${index})">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                previewContainer.appendChild(previewItem);
            };
            reader.readAsDataURL(item.file);
        });

        croppedImagesPreview.style.display = 'block';
    }

    // Add global function for removing images
    window.removeCroppedImage = function(index) {
        croppedImages.splice(index, 1);
        showCroppedImagesPreview();
    };

    // Handle form submission for new images
    document.getElementById('vehicleForm').addEventListener('submit', function(e) {
        if (croppedImages.length > 0) {
            const fileInput = document.getElementById('images');
            if (fileInput) {
                const dataTransfer = new DataTransfer();
                croppedImages.forEach(item => {
                    dataTransfer.items.add(item.file);
                });
                fileInput.files = dataTransfer.files;
            }
            // Allow normal PUT submission/redirects
        }
    });
});

// Admin Quick View Preview Functionality (if element exists)
document.addEventListener('DOMContentLoaded', function() {
    const previewBtn = document.getElementById('previewQuickView');
    if (!previewBtn) return;

    previewBtn.addEventListener('click', function() {
        const vehicleId = this.dataset.vehicleId;
        loadAdminQuickViewPreview(vehicleId);
    });

    function loadAdminQuickViewPreview(vehicleId) {
        const previewModal = new bootstrap.Modal(document.getElementById('adminQuickViewPreviewModal'));
        const contentDiv = document.getElementById('adminQuickViewContent');
        
        // Show loading state
        contentDiv.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3">Loading Quick View Preview...</p>
            </div>
        `;
        
        previewModal.show();
        
        // Fetch vehicle data
        fetch(`/api/vehicles/${vehicleId}/quick-view`)
            .then(response => response.json())
            .then(data => {
                // Create a mini version of the Quick View modal
                const quickViewHTML = createAdminQuickViewHTML(data);
                contentDiv.innerHTML = quickViewHTML;
                
                // Initialize the mini slideshow
                initializeAdminSlideshow();
            })
            .catch(error => {
                console.error('Error loading Quick View preview:', error);
                contentDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i> Failed to load Quick View preview.
                    </div>
                `;
            });
    }

    function createAdminQuickViewHTML(vehicle) {
        const images = vehicle.images || [];
        const slidesHTML = images.map((image, index) => `
            <div class="slide ${index === 0 ? 'active' : ''}" data-index="${index}">
                <img src="${image.image_url}" alt="Vehicle image ${index + 1}" class="main-image">
            </div>
        `).join('');
        
        const thumbnailsHTML = images.map((image, index) => `
            <div class="thumbnail ${index === 0 ? 'active' : ''}" data-index="${index}">
                <img src="${image.image_url}" alt="Vehicle thumbnail ${index + 1}">
            </div>
        `).join('');
        
        return `
            <div class="row g-4">
                <div class="col-12 col-xl-7">
                    <div class="quick-view-slideshow">
                        <div class="main-image-container">
                            <div class="slideshow-wrapper">
                                <div class="slideshow-container" id="adminSlideshowContainer">
                                    ${slidesHTML || '<div class="slide active"><img src="/assets/images/placeholder-vehicle.svg" alt="Vehicle" class="main-image"></div>'}
                                </div>
                                <button class="slideshow-nav prev" id="adminPrevBtn">
                                    <i class="bi bi-chevron-left"></i>
                                </button>
                                <button class="slideshow-nav next" id="adminNextBtn">
                                    <i class="bi bi-chevron-right"></i>
                                </button>
                                <div class="image-counter">
                                    <span id="adminCurrentImage">1</span> / <span id="adminTotalImages">${images.length || 1}</span>
                                </div>
                            </div>
                        </div>
                        <div class="thumbnail-container">
                            <div class="thumbnail-wrapper" id="adminThumbnailWrapper">
                                ${thumbnailsHTML || '<div class="thumbnail active"><img src="/assets/images/placeholder-vehicle.svg" alt="Vehicle thumbnail"></div>'}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-5">
                    <div class="product-info">
                        <h4 class="product-title fw-bold mb-1">${vehicle.brand?.name || ''} ${vehicle.model || ''}</h4>
                        <p class="mb-0 text-muted">${vehicle.description || 'Vehicle description'}</p>
                        
                        <div class="product-rating">
                            <div class="hstack gap-2 border p-1 mt-3 width-content">
                                <div><span class="rating-number">${vehicle.star_rating || 0}</span><i class="bi bi-star-fill ms-1 text-warning"></i></div>
                                <div class="vr"></div>
                                <div>${vehicle.star_rating ? vehicle.star_rating * 20 : 0} Ratings</div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="product-price d-flex align-items-center gap-3">
                            <div class="h4 fw-bold text-primary">USD ${vehicle.sale_price ? vehicle.sale_price.toLocaleString() : vehicle.price.toLocaleString()}</div>
                            ${vehicle.sale_price ? `<div class="h5 fw-light text-muted text-decoration-line-through">USD ${vehicle.price.toLocaleString()}</div>` : ''}
                        </div>
                        
                        <div class="vehicle-specs mt-3">
                            <h6 class="fw-bold mb-3">Vehicle Specifications</h6>
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Registration:</span>
                                        <span class="fw-bold">${vehicle.year || '-'}</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Production Year:</span>
                                        <span class="fw-bold">${vehicle.production_year || '-'}</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Mileage:</span>
                                        <span class="fw-bold">${vehicle.mileage ? vehicle.mileage.toLocaleString() + ' km' : '-'}</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Fuel Type:</span>
                                        <span class="fw-bold">${vehicle.fuel_type ? vehicle.fuel_type.charAt(0).toUpperCase() + vehicle.fuel_type.slice(1) : '-'}</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Transmission:</span>
                                        <span class="fw-bold">${vehicle.transmission ? vehicle.transmission.charAt(0).toUpperCase() + vehicle.transmission.slice(1) : '-'}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    function initializeAdminSlideshow() {
        const slides = document.querySelectorAll('#adminSlideshowContainer .slide');
        const thumbnails = document.querySelectorAll('#adminThumbnailWrapper .thumbnail');
        let currentIndex = 0;
        const totalSlides = slides.length;

        function goToSlide(index) {
            if (index < 0 || index >= totalSlides) return;
            
            slides[currentIndex].classList.remove('active');
            thumbnails[currentIndex].classList.remove('active');
            
            slides[index].classList.add('active');
            thumbnails[index].classList.add('active');
            
            currentIndex = index;
            document.getElementById('adminCurrentImage').textContent = currentIndex + 1;
        }

        function nextSlide() {
            const nextIndex = (currentIndex + 1) % totalSlides;
            goToSlide(nextIndex);
        }

        function previousSlide() {
            const prevIndex = currentIndex === 0 ? totalSlides - 1 : currentIndex - 1;
            goToSlide(prevIndex);
        }

        // Add event listeners
        document.getElementById('adminPrevBtn').addEventListener('click', previousSlide);
        document.getElementById('adminNextBtn').addEventListener('click', nextSlide);
        
        thumbnails.forEach((thumbnail, index) => {
            thumbnail.addEventListener('click', () => goToSlide(index));
        });
    }
});

// Image Reordering Functionality
document.addEventListener('DOMContentLoaded', function() {
    const reorderBtn = document.getElementById('reorderImages');
    if (!reorderBtn) return;

    let isReorderMode = false;
    
    reorderBtn.addEventListener('click', function() {
        isReorderMode = !isReorderMode;
        const imageGrid = document.getElementById('imageGrid');
        const reorderBtnEl = this;
        
        if (isReorderMode) {
            imageGrid.classList.add('reorder-mode');
            reorderBtnEl.innerHTML = '<i class="fas fa-save"></i> Save Order';
            reorderBtnEl.classList.remove('btn-outline-secondary');
            reorderBtnEl.classList.add('btn-success');
            
            // Enable drag and drop
            enableImageReordering();
        } else {
            imageGrid.classList.remove('reorder-mode');
            reorderBtnEl.innerHTML = '<i class="fas fa-sort"></i> Reorder';
            reorderBtnEl.classList.remove('btn-success');
            reorderBtnEl.classList.add('btn-outline-secondary');
            
            // Save the new order
            saveImageOrder();
        }
    });

    function enableImageReordering() {
        const imageItems = document.querySelectorAll('.image-item');
        
        imageItems.forEach(item => {
            item.addEventListener('dragstart', handleDragStart);
            item.addEventListener('dragover', handleDragOver);
            item.addEventListener('drop', handleDrop);
            item.addEventListener('dragend', handleDragEnd);
        });
    }

    function handleDragStart(e) {
        e.target.classList.add('dragging');
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/html', e.target.outerHTML);
    }

    function handleDragOver(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
    }

    function handleDrop(e) {
        e.preventDefault();
        const draggedItem = document.querySelector('.dragging');
        const dropTarget = e.target.closest('.image-item');
        
        if (draggedItem && dropTarget && draggedItem !== dropTarget) {
            const allItems = [...document.querySelectorAll('.image-item')];
            const draggedIndex = allItems.indexOf(draggedItem);
            const dropIndex = allItems.indexOf(dropTarget);
            
            if (draggedIndex < dropIndex) {
                dropTarget.parentNode.insertBefore(draggedItem, dropTarget.nextSibling);
            } else {
                dropTarget.parentNode.insertBefore(draggedItem, dropTarget);
            }
            
            updateImageOrderNumbers();
        }
    }

    function handleDragEnd(e) {
        e.target.classList.remove('dragging');
    }

    function updateImageOrderNumbers() {
        const imageItems = document.querySelectorAll('.image-item');
        imageItems.forEach((item, index) => {
            const badge = item.querySelector('.image-order-badge');
            if (badge) {
                badge.textContent = index + 1;
            }
        });
    }

    function saveImageOrder() {
        const imageItems = document.querySelectorAll('.image-item');
        const imageOrder = Array.from(imageItems).map(item => item.dataset.imageId);
        const vehicleId = document.querySelector('#previewQuickView')?.dataset?.vehicleId;
        
        if (!vehicleId) return;
        
        fetch(`/admin/vehicles/${vehicleId}/update-image-order`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ imageOrder })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', 'Image order updated successfully!');
            } else {
                showAlert('error', 'Failed to update image order.');
            }
        })
        .catch(error => {
            console.error('Error updating image order:', error);
            showAlert('error', 'An error occurred while updating image order.');
        });
    }

    // Helper function to show alerts
    function showAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.querySelector('.card-body').insertBefore(alertDiv, document.querySelector('.card-body').firstChild);
        
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }

    // Handle delete image
    const deleteButtons = document.querySelectorAll('.delete-image');
    deleteButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            if (confirm('Are you sure you want to delete this image?')) {
                const imageId = this.dataset.imageId;
                const vehicleId = this.dataset.vehicleId;
                const imageItem = this.closest('.col-md-3');
                const isPrimary = this.closest('.image-actions').querySelector('.badge.bg-success') !== null;
                const buttonElement = this;
                
                // Show loading state
                buttonElement.disabled = true;
                buttonElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
                
                fetch(`/admin/vehicles/${vehicleId}/images/${imageId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove the image item
                        imageItem.remove();
                        
                        // If this was the primary image, update the UI to show the new primary image
                        if (isPrimary) {
                            const remainingImages = document.querySelectorAll('.image-item');
                            if (remainingImages.length > 0) {
                                // The backend should have automatically set the next image as primary
                                // We need to update the UI to reflect this
                                updatePrimaryImageAfterDeletion(vehicleId);
                            }
                        }
                        
                        showAlert('success', 'Image deleted successfully!');
                    } else {
                        showAlert('error', 'Failed to delete image.');
                        // Reset button
                        buttonElement.disabled = false;
                        buttonElement.innerHTML = 'Delete';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('error', 'An error occurred while deleting the image.');
                    // Reset button
                    buttonElement.disabled = false;
                    buttonElement.innerHTML = 'Delete';
                });
            }
        });
    });

    // Function to update primary image UI after deletion
    function updatePrimaryImageAfterDeletion(vehicleId) {
        // Get the first remaining image and make it primary
        const firstImage = document.querySelector('.image-item');
        if (firstImage) {
            const imageId = firstImage.dataset.imageId;
            const imageOverlay = firstImage.querySelector('.image-overlay');
            const imageActions = imageOverlay.querySelector('.image-actions');
            
            // Update the UI to show this image as primary
            imageActions.innerHTML = `
                <span class="badge bg-success position-absolute top-0 start-0 m-2">Primary</span>
                <button type="button" class="btn btn-sm btn-outline-danger delete-image" 
                        data-image-id="${imageId}" data-vehicle-id="${vehicleId}">
                    Delete
                </button>
            `;
            
            // Re-attach event listener to the new delete button
            const newDeleteBtn = imageActions.querySelector('.delete-image');
            newDeleteBtn.addEventListener('click', function() {
                if (confirm('Are you sure you want to delete this image?')) {
                    const imageId = this.dataset.imageId;
                    const vehicleId = this.dataset.vehicleId;
                    const imageItem = this.closest('.col-md-3');
                    const isPrimary = this.closest('.image-actions').querySelector('.badge.bg-success') !== null;
                    const buttonElement = this;
                    
                    buttonElement.disabled = true;
                    buttonElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
                    
                    fetch(`/admin/vehicles/${vehicleId}/images/${imageId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            imageItem.remove();
                            if (isPrimary) {
                                updatePrimaryImageAfterDeletion(vehicleId);
                            }
                            showAlert('success', 'Image deleted successfully!');
                        } else {
                            showAlert('error', 'Failed to delete image.');
                            buttonElement.disabled = false;
                            buttonElement.innerHTML = 'Delete';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showAlert('error', 'An error occurred while deleting the image.');
                        buttonElement.disabled = false;
                        buttonElement.innerHTML = 'Delete';
                    });
                }
            });
        }
    });

    // Handle set primary image
    const setPrimaryButtons = document.querySelectorAll('.set-primary');
    setPrimaryButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            const imageId = this.dataset.imageId;
            const vehicleId = this.dataset.vehicleId;
            const buttonElement = this;
            
            // Show loading state
            buttonElement.disabled = true;
            buttonElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Setting...';
            
            fetch(`/admin/vehicles/${vehicleId}/images/${imageId}/primary`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update UI dynamically
                    updatePrimaryImageUI(imageId, vehicleId);
                    showAlert('success', 'Primary image updated successfully!');
                } else {
                    showAlert('error', 'Failed to update primary image.');
                    // Reset button
                    buttonElement.disabled = false;
                    buttonElement.innerHTML = 'Set Primary';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('error', 'An error occurred while setting primary image.');
                // Reset button
                buttonElement.disabled = false;
                buttonElement.innerHTML = 'Set Primary';
            });
        });
    });

    // Function to update the UI after setting primary image
    function updatePrimaryImageUI(newPrimaryImageId, vehicleId) {
        const imageGrid = document.getElementById('imageGrid');
        const imageItems = imageGrid.querySelectorAll('.image-item');
        
        imageItems.forEach(function(item) {
            const imageId = item.dataset.imageId;
            const imageOverlay = item.querySelector('.image-overlay');
            const imageActions = imageOverlay.querySelector('.image-actions');
            
            if (imageId == newPrimaryImageId) {
                // This image is now primary
                imageActions.innerHTML = `
                    <span class="badge bg-success position-absolute top-0 start-0 m-2">Primary</span>
                    <button type="button" class="btn btn-sm btn-outline-danger delete-image" 
                            data-image-id="${imageId}" data-vehicle-id="${vehicleId}">
                        Delete
                    </button>
                `;
            } else {
                // This image is no longer primary
                imageActions.innerHTML = `
                    <button type="button" class="btn btn-sm btn-outline-primary set-primary" 
                            data-image-id="${imageId}" data-vehicle-id="${vehicleId}">
                        Set Primary
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger delete-image" 
                            data-image-id="${imageId}" data-vehicle-id="${vehicleId}">
                        Delete
                    </button>
                `;
                
                // Re-attach event listener to the new Set Primary button
                const newSetPrimaryBtn = imageActions.querySelector('.set-primary');
                newSetPrimaryBtn.addEventListener('click', function() {
                    const imageId = this.dataset.imageId;
                    const vehicleId = this.dataset.vehicleId;
                    const buttonElement = this;
                    
                    // Show loading state
                    buttonElement.disabled = true;
                    buttonElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Setting...';
                    
                    fetch(`/admin/vehicles/${vehicleId}/images/${imageId}/primary`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            updatePrimaryImageUI(imageId, vehicleId);
                            showAlert('success', 'Primary image updated successfully!');
                        } else {
                            showAlert('error', 'Failed to update primary image.');
                            buttonElement.disabled = false;
                            buttonElement.innerHTML = 'Set Primary';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showAlert('error', 'An error occurred while setting primary image.');
                        buttonElement.disabled = false;
                        buttonElement.innerHTML = 'Set Primary';
                    });
                });
            }
        });
    }
});
</script>
@push('scripts')
<script>
// Nested Dropdown (desktop hover, mobile tap) – same behavior as create view
document.addEventListener('DOMContentLoaded', function() {
    const isTouch = ('ontouchstart' in window) || navigator.maxTouchPoints > 0;
    const brandTrigger = document.getElementById('brandTrigger');
    const brandMenu = document.getElementById('brandMenu');
    const selectedBrandText = document.getElementById('selectedBrandText');
    const brandIdInput = document.getElementById('brand_id');
    const selectedModelInput = document.getElementById('selected_model');

    if (!brandTrigger || !brandMenu) return;

    function closeAllMenus() {
        document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('show'));
        document.querySelectorAll('.submenu').forEach(m => m.classList.remove('show'));
        document.querySelectorAll('.dropdown-trigger').forEach(t => t.classList.remove('active'));
        document.body.style.overflow = '';
    }

    // Toggle main dropdown
    brandTrigger.addEventListener('click', function(e) {
        e.stopPropagation();
        brandMenu.classList.toggle('show');
        brandTrigger.classList.toggle('active');
    });

    // Close when clicking outside
    document.addEventListener('click', function(e) {
        if (!brandTrigger.contains(e.target) && !brandMenu.contains(e.target)) {
            closeAllMenus();
        }
    });

    const brandItems = document.querySelectorAll('.dropdown-item.has-submenu');

    // Desktop: open submenu on hover
    if (!isTouch) {
        brandItems.forEach(item => {
            const submenu = item.querySelector('.submenu');
            item.addEventListener('mouseenter', function() {
                document.querySelectorAll('.submenu').forEach(sm => sm.classList.remove('show'));
                submenu.classList.add('show');
            });
            item.addEventListener('mouseleave', function() {
                submenu.classList.remove('show');
            });
        });
    } else {
        // Mobile: toggle submenu on tap
        brandItems.forEach(item => {
            item.addEventListener('click', function(e) {
                e.stopPropagation();
                const submenu = this.querySelector('.submenu');
                document.querySelectorAll('.submenu').forEach(sm => {
                    if (sm !== submenu) sm.classList.remove('show');
                });
                submenu.classList.toggle('show');
            });
        });
    }

    // Select model
    document.querySelectorAll('.submenu-item').forEach(item => {
        item.addEventListener('click', function(e) {
            e.stopPropagation();
            const brandItem = this.closest('.dropdown-item.has-submenu');
            const brandName = brandItem ? brandItem.getAttribute('data-brand-name') : '';
            const brandId = brandItem ? brandItem.getAttribute('data-brand-id') : '';
            const modelName = this.getAttribute('data-value') || this.textContent;

            if (modelName && modelName !== 'No models available') {
                selectedBrandText.textContent = `${brandName} - ${modelName}`;
                brandIdInput.value = brandId;
                selectedModelInput.value = modelName;
                closeAllMenus();
            }
        });
    });
});
</script>
@endpush

@push('styles')
<style>
/* Nested Dropdown Styles (parity with create view) */
.dropdown-container { position: relative; width: 100%; }
.nested-dropdown { position: relative; width: 100%; }

.dropdown-trigger {
    display: flex; justify-content: space-between; align-items: center;
    padding: 0.375rem 0.75rem; font-size: 1rem; line-height: 1.5; color: #212529;
    background-color: #fff; border: 1px solid #ced4da; border-radius: 0.375rem;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out; cursor: pointer;
}
.dropdown-trigger:hover { border-color: #86b7fe; box-shadow: 0 0 0 0.25rem rgba(13,110,253,0.25); }
.dropdown-trigger i { transition: transform 0.3s ease; }
.dropdown-trigger.active i { transform: rotate(180deg); }

.dropdown-menu {
    position: absolute; top: 100%; left: 0; right: 0; z-index: 1000; display: none;
    min-width: 100%; padding: 0.5rem 0; margin: 0; font-size: 1rem; color: #212529; text-align: left;
    background-color: #fff; border: 1px solid rgba(0,0,0,0.15); border-radius: 0.375rem;
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.175);
}
.dropdown-menu.show { display: block; }

.dropdown-item {
    position: relative; display: flex; justify-content: space-between; align-items: center;
    width: 100%; padding: 0.25rem 1rem; color: #212529; background-color: transparent; border: 0; cursor: pointer;
}
.dropdown-item:hover { background-color: #e9ecef; }
.dropdown-item.has-submenu:hover { background-color: #f8f9fa; }
.dropdown-item.has-submenu i { font-size: 0.875rem; transition: transform 0.3s ease; }
.dropdown-item.has-submenu:hover i { transform: translateX(2px); }

.submenu {
    position: absolute; top: 0; left: 100%; z-index: 1001; display: none; min-width: 200px; padding: 0.5rem 0;
    background-color: #fff; border: 1px solid rgba(0,0,0,0.15); border-radius: 0.375rem; box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.175);
}
.submenu.show { display: block; }
.submenu-item { display: block; width: 100%; padding: 0.25rem 1rem; cursor: pointer; }
.submenu-item:hover { background-color: #e9ecef; }

@media (max-width: 768px) {
    .dropdown-menu, .submenu { max-width: 100vw; width: 100%; }
    .submenu { position: static; box-shadow: none; border: none; border-top: 1px solid #dee2e6; border-radius: 0; }
}
</style>
@endpush


@endsection
