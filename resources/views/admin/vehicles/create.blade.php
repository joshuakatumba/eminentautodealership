@extends('admin.layouts.app')

@section('title', 'Add New Vehicle')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Add New Vehicle</h4>
                    <a href="{{ route('admin.vehicles.index') }}" class="btn btn-secondary btn-back">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.vehicles.store') }}" method="POST" enctype="multipart/form-data" id="vehicleForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="mb-3">Basic Information</h5>
                                
                                <div class="mb-3">
                                    <label for="category_id" class="form-label">Category</label>
                                    <select class="form-select medium-input @error('category_id') is-invalid @enderror" 
                                            id="category_id" name="category_id" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                                                <span id="selectedBrandText">Select Brand & Model</span>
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
                                                    <div class="dropdown-item has-submenu" data-brand-id="{{ $brand->id }}" data-brand-name="{{ $brand->name }}">
                                                        <span>{{ $brand->name }}</span>
                                                        <i class="fas fa-chevron-right"></i>
                                                        <div class="submenu">
                                                            @if(isset($brandModelsData[strtoupper($brand->name)]))
                                                                @foreach($brandModelsData[strtoupper($brand->name)] as $model)
                                                                    <div class="submenu-item" data-value="{{ $model }}">{{ $model }}</div>
                                                                @endforeach
                                                            @else
                                                                <div class="submenu-item" data-value="">No models available</div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        <input type="hidden" id="brand_id" name="brand_id" value="{{ old('brand_id') }}" required>
                                        <input type="hidden" id="selected_model" name="selected_model" value="{{ old('selected_model') }}">
                                    </div>
                                    @error('brand_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="year" class="form-label">Registration</label>
                                    <input type="number" class="form-control medium-input @error('year') is-invalid @enderror" 
                                           id="year" name="year" value="{{ old('year') }}" 
                                           min="1900" max="{{ date('Y') + 1 }}" required>
                                    @error('year')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="production_year" class="form-label">Production Year</label>
                                    <input type="number" class="form-control medium-input @error('production_year') is-invalid @enderror" 
                                           id="production_year" name="production_year" value="{{ old('production_year') }}" 
                                           min="1900" max="{{ date('Y') + 1 }}">
                                    @error('production_year')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="vin_number" class="form-label">VIN Number</label>
                                    <input type="text" class="form-control medium-input @error('vin_number') is-invalid @enderror" 
                                           id="vin_number" name="vin_number" value="{{ old('vin_number') }}" 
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
                                    <input type="number" class="form-control medium-input @error('mileage') is-invalid @enderror" 
                                           id="mileage" name="mileage" value="{{ old('mileage') }}" 
                                           min="0" required>
                                    @error('mileage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="engine_size" class="form-label">Engine Size</label>
                                    <input type="text" class="form-control medium-input @error('engine_size') is-invalid @enderror" 
                                           id="engine_size" name="engine_size" value="{{ old('engine_size') }}" placeholder="e.g. 1.5L">
                                    @error('engine_size')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="fuel_type" class="form-label">Fuel Type</label>
                                    <select class="form-select medium-input @error('fuel_type') is-invalid @enderror" 
                                            id="fuel_type" name="fuel_type" required>
                                        <option value="petrol" {{ old('fuel_type') == 'petrol' ? 'selected' : '' }}>Petrol</option>
                                        <option value="diesel" {{ old('fuel_type') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                        <option value="electric" {{ old('fuel_type') == 'electric' ? 'selected' : '' }}>Electric</option>
                                        <option value="hybrid" {{ old('fuel_type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                    </select>
                                    @error('fuel_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="transmission" class="form-label">Transmission</label>
                                    <select class="form-select medium-input @error('transmission') is-invalid @enderror" 
                                            id="transmission" name="transmission" required>
                                        <option value="">Select Transmission</option>
                                        <option value="automatic" {{ old('transmission') == 'automatic' ? 'selected' : '' }}>Automatic</option>
                                        <option value="manual" {{ old('transmission') == 'manual' ? 'selected' : '' }}>Manual</option>
                                        <option value="cvt" {{ old('transmission') == 'cvt' ? 'selected' : '' }}>CVT</option>
                                    </select>
                                    @error('transmission')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="color" class="form-label">Color</label>
                                    <input type="text" class="form-control medium-input @error('color') is-invalid @enderror" 
                                           id="color" name="color" value="{{ old('color') }}" required>
                                    @error('color')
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
                                        <input type="number" class="form-control medium-input @error('price') is-invalid @enderror" 
                                               id="price" name="price" value="{{ old('price') }}" 
                                               min="0" step="0.01" required>
                                    </div>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="sale_price" class="form-label">Sale Price (Optional)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">USD</span>
                                        <input type="number" class="form-control medium-input @error('sale_price') is-invalid @enderror" 
                                               id="sale_price" name="sale_price" value="{{ old('sale_price') }}" 
                                               min="0" step="0.01">
                                    </div>
                                    @error('sale_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select medium-input @error('status') is-invalid @enderror" 
                                            id="status" name="status" required>
                                        <option value="">Select Status</option>
                                        <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Available</option>
                                        <option value="sold" {{ old('status') == 'sold' ? 'selected' : '' }}>Sold</option>
                                        <option value="reserved" {{ old('status') == 'reserved' ? 'selected' : '' }}>Reserved</option>
                                        <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <h5 class="mb-3">Rating & Discount</h5>
                                
                                <div class="mb-3">
                                    <label for="star_rating" class="form-label">Star Rating</label>
                                    <select class="form-select medium-input @error('star_rating') is-invalid @enderror" 
                                            id="star_rating" name="star_rating">
                                        <option value="0" {{ old('star_rating', 0) == 0 ? 'selected' : '' }}>No Rating</option>
                                        <option value="1" {{ old('star_rating') == 1 ? 'selected' : '' }}>1 Star</option>
                                        <option value="2" {{ old('star_rating') == 2 ? 'selected' : '' }}>2 Stars</option>
                                        <option value="3" {{ old('star_rating') == 3 ? 'selected' : '' }}>3 Stars</option>
                                        <option value="4" {{ old('star_rating') == 4 ? 'selected' : '' }}>4 Stars</option>
                                        <option value="5" {{ old('star_rating') == 5 ? 'selected' : '' }}>5 Stars</option>
                                    </select>
                                    @error('star_rating')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="discount_percentage" class="form-label">Discount Percentage</label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" class="form-control medium-input @error('discount_percentage') is-invalid @enderror" 
                                               id="discount_percentage" name="discount_percentage" value="{{ old('discount_percentage', 0) }}" 
                                               min="0" max="100">
                                        <span class="input-group-text">%</span>
                                    </div>
                                    @error('discount_percentage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="discount_start_date" class="form-label">Discount Start Date</label>
                                    <input type="date" class="form-control medium-input @error('discount_start_date') is-invalid @enderror" 
                                           id="discount_start_date" name="discount_start_date" value="{{ old('discount_start_date') }}">
                                    @error('discount_start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="discount_end_date" class="form-label">Discount End Date</label>
                                    <input type="date" class="form-control medium-input @error('discount_end_date') is-invalid @enderror" 
                                           id="discount_end_date" name="discount_end_date" value="{{ old('discount_end_date') }}">
                                    @error('discount_end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="mb-3">Categorization</h5>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_new_arrival" 
                                               name="is_new_arrival" value="1" {{ old('is_new_arrival') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_new_arrival">
                                            New Arrival
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_best_seller" 
                                               name="is_best_seller" value="1" {{ old('is_best_seller') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_best_seller">
                                            Best Seller
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_trending" 
                                               name="is_trending" value="1" {{ old('is_trending') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_trending">
                                            Trending
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_special_offer" 
                                               name="is_special_offer" value="1" {{ old('is_special_offer') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_special_offer">
                                            Special Offer
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_featured" 
                                               name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_featured">
                                            Featured Vehicle
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <h5 class="mb-3">Images</h5>
                                
                                <div class="mb-3">
                                    <label for="images" class="form-label">Vehicle Images</label>
                                    <input type="file" class="form-control medium-input @error('images') is-invalid @enderror" 
                                           id="images" name="images[]" multiple accept="image/*">
                                    <div class="form-text">
                                        Select multiple images (JPEG, PNG, JPG, GIF, WEBP). Maximum file size: 10MB per image.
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
                                    <textarea class="form-control medium-input @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="5">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create Vehicle
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
/* Prevent horizontal overflow on mobile */
html, body { max-width: 100%; overflow-x: hidden; }
.card-body { overflow-x: hidden; }

/* Back button: rounded + compact on mobile */
.btn-back { border-radius: 0.5rem; }
@media (max-width: 768px) {
    .btn-back { padding: 0.35rem 0.6rem; font-size: 0.9rem; }
}

/* Medium width form controls */
.medium-input {
    max-width: 350px !important;
    width: 100% !important;
}

.medium-input[type="number"] {
    max-width: 200px !important;
}

textarea.medium-input {
    max-width: 100% !important;
    min-height: 100px;
}

select.medium-input {
    max-width: 350px !important;
}

/* Responsive base styles */
@media (max-width: 768px) {
    .form-label {
        font-size: 14px;
        margin-bottom: 0.25rem;
    }
    
    .form-control, .form-select, .dropdown-trigger {
        font-size: 14px;
        height: 36px;
        padding: 0.25rem 0.5rem;
    }
    
    .card-body {
        padding: 0.75rem;
    }
    
    h5 {
        font-size: 1.1rem;
        margin: 1rem 0 0.75rem;
    }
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
<script>
// Nested Dropdown (unified: desktop hover, mobile tap)
document.addEventListener('DOMContentLoaded', function() {
    const isTouch = ('ontouchstart' in window) || navigator.maxTouchPoints > 0;
    const brandTrigger = document.getElementById('brandTrigger');
    const brandMenu = document.getElementById('brandMenu');
    const selectedBrandText = document.getElementById('selectedBrandText');
    const brandIdInput = document.getElementById('brand_id');
    const selectedModelInput = document.getElementById('selected_model');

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
                selectedBrandText.textContent = `${brandName} - ${modelName}`.trim();
                brandIdInput.value = brandId;
                selectedModelInput.value = modelName;
            }

            closeAllMenus();
        });
    });
});
</script>
@endsection