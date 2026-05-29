@extends('admin.layouts.app')

@section('title', 'Edit Package - ' . $package->name)

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title">Edit Package: {{ $package->name }}</h4>
                            <div>
                                <a href="{{ route('admin.packages.show', $package->id) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye me-1"></i> View
                                </a>
                                <a href="{{ route('admin.packages.index') }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i> Back
                                </a>
                            </div>
                        </div>

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.packages.update', $package->id) }}" method="POST" id="packageForm">
                            @csrf
                            @method('PUT')

                            <!-- Basic Information -->
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Basic Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-medium">Package Name *</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                   name="name" value="{{ old('name', $package->name) }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-medium">Target Type *</label>
                                            <select class="form-select @error('target_type') is-invalid @enderror" 
                                                    name="target_type" id="targetType" required>
                                                <option value="student" {{ old('target_type', $package->target_type ?? 'student') == 'student' ? 'selected' : '' }}>Student (Test Series)</option>
                                                <option value="teacher" {{ old('target_type', $package->target_type ?? 'student') == 'teacher' ? 'selected' : '' }}>Teacher</option>
                                            </select>
                                            @error('target_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-medium">Package Type *</label>
                                            <select class="form-select @error('package_type') is-invalid @enderror" 
                                                    name="package_type" id="packageType" required>
                                                <option value="test_series" {{ old('package_type', $package->package_type) == 'test_series' ? 'selected' : '' }}>Test Series</option>
                                                <option value="course" {{ old('package_type', $package->package_type) == 'course' ? 'selected' : '' }}>Course</option>
                                                <option value="bundle" {{ old('package_type', $package->package_type) == 'bundle' ? 'selected' : '' }}>Bundle</option>
                                            </select>
                                            @error('package_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-medium">Subcategory *</label>
                                            <select class="form-select @error('subcategory_id') is-invalid @enderror" 
                                                    name="subcategory_id" id="subcategoryId" required>
                                                <option value="">Select Subcategory</option>
                                                @foreach($subcategories as $subcategory)
                                                    <option value="{{ $subcategory->id }}" {{ old('subcategory_id', $package->subcategory_id) == $subcategory->id ? 'selected' : '' }}>
                                                        {{ $subcategory->name }} ({{ $subcategory->category->name ?? 'No Category' }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('subcategory_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-12 mb-3">
                                            <label class="form-label fw-medium">Description</label>
                                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                                      name="description" rows="3">{{ old('description', $package->description) }}</textarea>
                                            @error('description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Package Durations with Pricing -->
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Package Durations & Pricing</h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted mb-3">Select durations and set prices for each (Actual Price / Discount Price)</p>
                                    
                                    <div id="durationsContainer">
                                        <div class="alert alert-info">
                                            Loading durations...
                                        </div>
                                    </div>
                                    
                                    <input type="hidden" name="durations_data" id="durationsData" value="{{ json_encode($package->durations ?? []) }}">
                                    
                                    @error('durations')
                                        <div class="text-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Included Items -->
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Included Items</h5>
                                </div>
                                <div class="card-body">
                                    <!-- Info Message -->
                                    <div class="alert alert-info mb-3">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Showing <strong>paid test series</strong> for selected subcategory only.
                                    </div>

                                    <div id="itemsContainer">
                                        <div class="text-center py-3">
                                            <i class="fas fa-spinner fa-spin"></i> Loading items...
                                        </div>
                                    </div>
                                    <div id="selectedItemsInfo" class="mt-2 text-muted">
                                        <small>Loading items...</small>
                                    </div>
                                    @error('included_items')
                                        <div class="text-danger mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Features -->
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Features</h5>
                                </div>
                                <div class="card-body">
                                    <div id="featuresContainer">
                                        @php
                                            $features = old('features', $package->features ?? []);
                                        @endphp
                                        
                                        @if(count($features) > 0)
                                            @foreach($features as $index => $feature)
                                                <div class="feature-item mb-2">
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" 
                                                               name="features[]" value="{{ $feature }}" 
                                                               placeholder="Enter feature">
                                                        <button class="btn btn-outline-danger remove-feature" type="button">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="feature-item mb-2">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" 
                                                           name="features[]" placeholder="Enter feature">
                                                    <button class="btn btn-outline-danger remove-feature" type="button">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <button type="button" class="btn btn-sm btn-primary mt-2" id="addFeature">
                                        <i class="fas fa-plus me-1"></i> Add Feature
                                    </button>
                                </div>
                            </div>

                            <!-- Settings -->
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Settings</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                       name="is_active" id="isActive" value="1" 
                                                       {{ old('is_active', $package->is_active) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="isActive">
                                                    Active
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-md-3 mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                       name="is_popular" id="isPopular" value="1" 
                                                       {{ old('is_popular', $package->is_popular) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="isPopular">
                                                    Mark as Popular
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-md-3 mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                       name="is_featured" id="isFeatured" value="1" 
                                                       {{ old('is_featured', $package->is_featured) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="isFeatured">
                                                    Mark as Featured
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-md-3 mb-3">
                                            <label class="form-label fw-medium">Sort Order</label>
                                            <input type="number" class="form-control" name="sort_order" 
                                                   value="{{ old('sort_order', $package->sort_order) }}" min="0">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Update Package
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script>
$(document).ready(function() {
    // Disable datepicker error
    if (!$.fn.datepicker) {
        $.fn.datepicker = function() { return this; };
    }
    
    // Convert included_items to integers for comparison
    let selectedItems = @json($package->included_items ?? []);
    selectedItems = selectedItems.map(function(item) {
        return parseInt(item);
    });
    
    console.log('Selected Items (converted):', selectedItems);
    
    // Initialize durations data from package
    window.durationsData = @json($package->durations ?? []);
    
    // Load durations for edit
    function loadDurationsForEdit() {
        let targetType = $('#targetType').val() || 'student';
        let durationType = (targetType === 'student') ? 'test_series' : 'teacher';
        
        $('#durationsContainer').html(`
            <div class="text-center py-4">
                <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                <p class="mt-2">Loading durations...</p>
            </div>
        `);
        
        $.ajax({
            url: '{{ route("admin.packages.get-durations") }}',
            type: 'GET',
            data: { type: durationType },
            success: function(response) {
                if (response.success && response.durations.length > 0) {
                    displayDurationsTableWithSelection(response.durations);
                } else {
                    $('#durationsContainer').html('<div class="alert alert-warning">No durations found</div>');
                }
            },
            error: function(xhr) {
                $('#durationsContainer').html('<div class="alert alert-danger">Error loading durations</div>');
                console.error('Error:', xhr);
            }
        });
    }
    
    function displayDurationsTableWithSelection(durations) {
        let html = `
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="bg-light">
                        <tr>
                            <th>Duration</th>
                            <th width="80">Include</th>
                            <th>Actual Price (₹)</th>
                            <th>Discount Price (₹)</th>
                            <th>Final Price</th>
                            <th>Discount %</th>
                        </tr>
                    </thead>
                    <tbody>
        `;
        
        durations.forEach(function(duration) {
            let isSelected = window.durationsData[duration.id] ? true : false;
            let actualPrice = window.durationsData[duration.id]?.actual_price || duration.actual_price;
            let discountPrice = window.durationsData[duration.id]?.discount_price || duration.discount_price || duration.actual_price;
            let finalPrice = discountPrice;
            let discountPercent = actualPrice > 0 ? Math.round(((actualPrice - discountPrice) / actualPrice) * 100) : 0;
            
            html += `<tr data-id="${duration.id}" data-name="${duration.name}">`;
            html += `<td>
                        <strong>${duration.name}</strong>
                        <br><small class="text-muted">${duration.days} days</small>
                     </td>`;
            html += `<td class="text-center">
                        <input type="checkbox" class="duration-checkbox" value="${duration.id}" 
                               data-id="${duration.id}" ${isSelected ? 'checked' : ''}>
                     </td>`;
            html += `<td>
                        <input type="number" class="form-control form-control-sm actual-price" 
                               value="${actualPrice}" min="0" step="0.01" ${!isSelected ? 'disabled' : ''}>
                     </td>`;
            html += `<td>
                        <input type="number" class="form-control form-control-sm discount-price" 
                               value="${discountPrice}" min="0" step="0.01" ${!isSelected ? 'disabled' : ''}>
                     </td>`;
            html += `<td class="final-price align-middle fw-bold text-success">₹${finalPrice.toFixed(2)}</td>`;
            html += `<td class="discount-percent align-middle">
                        <span class="badge ${discountPercent > 0 ? 'badge-success' : 'badge-secondary'}">
                            ${discountPercent}% off
                        </span>
                     </td>`;
            html += '</tr>';
        });
        
        html += `
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                <button type="button" class="btn btn-success" id="addSelectedDurations">
                    <i class="fas fa-sync me-1"></i> Update Durations
                </button>
                <button type="button" class="btn btn-outline-secondary" id="selectAllDurations">
                    <i class="fas fa-check-double me-1"></i> Select All
                </button>
            </div>
            <div class="mt-2" id="selectedCount"></div>
        `;
        
        $('#durationsContainer').html(html);
        updateSelectedCount();
    }

    // Target type change
    $('#targetType').change(function() {
        loadDurationsForEdit();
    });

    // Enable/disable price inputs when checkbox is checked
    $(document).on('change', '.duration-checkbox', function() {
        let row = $(this).closest('tr');
        let isChecked = $(this).is(':checked');
        
        row.find('.actual-price, .discount-price').prop('disabled', !isChecked);
        
        let id = $(this).val();
        if (!isChecked && window.durationsData[id]) {
            delete window.durationsData[id];
        }
        
        updateSelectedCount();
    });

    // Update final price when prices change
    $(document).on('input', '.actual-price, .discount-price', function() {
        let row = $(this).closest('tr');
        let actualPrice = parseFloat(row.find('.actual-price').val()) || 0;
        let discountPrice = parseFloat(row.find('.discount-price').val()) || actualPrice;
        let finalPrice = discountPrice;
        let discountPercent = actualPrice > 0 ? Math.round(((actualPrice - discountPrice) / actualPrice) * 100) : 0;
        
        row.find('.final-price').text('₹' + finalPrice.toFixed(2));
        row.find('.discount-percent .badge')
           .text(discountPercent + '% off')
           .toggleClass('badge-success', discountPercent > 0)
           .toggleClass('badge-secondary', discountPercent === 0);
    });

    // Select all durations
    $(document).on('click', '#selectAllDurations', function() {
        $('.duration-checkbox').each(function() {
            $(this).prop('checked', true).trigger('change');
        });
    });

    // Add selected durations
    $(document).on('click', '#addSelectedDurations', function() {
        let newDurationsData = {};
        let selectedCount = 0;
        
        $('.duration-checkbox:checked').each(function() {
            let row = $(this).closest('tr');
            let id = $(this).val();
            let name = row.closest('tr').data('name');
            let actualPrice = parseFloat(row.find('.actual-price').val()) || 0;
            let discountPrice = parseFloat(row.find('.discount-price').val()) || actualPrice;
            
            newDurationsData[id] = {
                id: parseInt(id),
                name: name,
                actual_price: actualPrice,
                discount_price: discountPrice
            };
            selectedCount++;
        });
        
        window.durationsData = newDurationsData;
        $('#durationsData').val(JSON.stringify(window.durationsData));
        
        if (selectedCount > 0) {
            alert(selectedCount + ' duration(s) updated successfully!');
        } else {
            alert('Please select at least one duration');
        }
        
        updateSelectedCount();
    });

    function updateSelectedCount() {
        let count = Object.keys(window.durationsData).length;
        $('#selectedCount').html(`
            <div class="alert alert-info py-2">
                <strong>${count}</strong> duration(s) selected
            </div>
        `);
    }

    // Load items based on package type and subcategory - FIXED VERSION
    function loadItems(packageType) {
        if (!packageType) {
            $('#itemsContainer').empty();
            $('#selectedItemsInfo').text('Please select a package type first');
            return;
        }

        $('#selectedItemsInfo').html('<i class="fas fa-spinner fa-spin me-2"></i>Loading items...');

        // Get selected subcategory
        let subcategoryId = $('#subcategoryId').val();
        
        // If no subcategory selected, show message
        if (!subcategoryId) {
            $('#itemsContainer').html(`
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Please select a subcategory first to view available test series.
                </div>
            `);
            $('#selectedItemsInfo').html('<small>0 items selected</small>');
            return;
        }

        console.log('Loading items for type:', packageType, 'subcategory:', subcategoryId);

        $.ajax({
            url: '{{ route("admin.packages.get-items") }}',
            type: 'GET',
            data: { 
                type: packageType,
                subcategory_id: subcategoryId
            },
            success: function(response) {
                if (response.success) {
                    let html = '<label class="form-label fw-medium mb-3">Select Items *</label>';
                    
                    if (response.items.length === 0) {
                        html += `
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                No paid test series found for this subcategory.
                            </div>`;
                    } else {
                        html += '<div class="row" style="max-height: 300px; overflow-y: auto;">';
                        
                        response.items.forEach(function(item) {
                            // Convert both to integers for comparison
                            let itemId = parseInt(item.id);
                            let isChecked = selectedItems.includes(itemId);
                            
                            console.log('Item:', itemId, 'Selected:', selectedItems, 'Checked:', isChecked);
                            
                            html += `<div class="col-md-6 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input item-checkbox" type="checkbox" 
                                           name="included_items[]" value="${item.id}" 
                                           id="item_${item.id}" ${isChecked ? 'checked' : ''}>
                                    <label class="form-check-label" for="item_${item.id}">
                                        ${item.name}
                                    </label>
                                </div>
                            </div>`;
                        });
                        
                        html += '</div>';
                    }
                    
                    $('#itemsContainer').html(html);
                    
                    let selectedCount = $('.item-checkbox:checked').length;
                    $('#selectedItemsInfo').html(`<small>${selectedCount} items selected</small>`);
                }
            },
            error: function(xhr) {
                $('#selectedItemsInfo').text('Error loading items');
                console.error('Items Error:', xhr);
            }
        });
    }

    // Package type change
    $('#packageType').change(function() {
        loadItems($(this).val());
    });

    // Subcategory change
    $('#subcategoryId').change(function() {
        let packageType = $('#packageType').val();
        if (packageType) {
            loadItems(packageType);
        }
    });

    // Load items on page load
    setTimeout(function() {
        loadItems('{{ $package->package_type }}');
    }, 500); // Small delay to ensure DOM is ready

    // Load durations on page load
    loadDurationsForEdit();

    // Update selected count when checkboxes change
    $(document).on('change', '.item-checkbox', function() {
        let selectedCount = $('.item-checkbox:checked').length;
        $('#selectedItemsInfo').html(`<small>${selectedCount} items selected</small>`);
    });

    // Add feature
    $('#addFeature').click(function() {
        $('#featuresContainer').append(`
            <div class="feature-item mb-2">
                <div class="input-group">
                    <input type="text" class="form-control" 
                           name="features[]" placeholder="Enter feature">
                    <button class="btn btn-outline-danger remove-feature" type="button">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `);
    });

    // Remove feature
    $(document).on('click', '.remove-feature', function() {
        if ($('.feature-item').length > 1) {
            $(this).closest('.feature-item').remove();
        } else {
            $(this).closest('.feature-item').find('input').val('');
        }
    });

    // Form validation before submit
    $('#packageForm').submit(function(e) {
        let selectedCount = $('.item-checkbox:checked').length;
        if (selectedCount === 0) {
            e.preventDefault();
            alert('Please select at least one item to include in the package');
            return false;
        }
        
        let selectedDurations = Object.keys(window.durationsData).length;
        if (selectedDurations === 0) {
            e.preventDefault();
            alert('Please select at least one duration for the package');
            return false;
        }
        
        $('#durationsData').val(JSON.stringify(window.durationsData));
    });
});
</script>
@endsection