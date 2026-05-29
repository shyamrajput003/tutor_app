@extends('admin.layouts.app')

@section('title', 'Edit Duration - ' . $packageDuration->name)

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="card-title">Edit Duration: {{ $packageDuration->name }}</h4>
                            <a href="{{ route('admin.package-durations.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </a>
                        </div>

                        <form action="{{ route('admin.package-durations.update', $packageDuration->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Duration Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           name="name" value="{{ old('name', $packageDuration->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Type *</label>
                                    <select class="form-select @error('type') is-invalid @enderror" name="type" required>
                                        <option value="test_series" {{ old('type', $packageDuration->type) == 'test_series' ? 'selected' : '' }}>Test Series (Student)</option>
                                        <option value="teacher" {{ old('type', $packageDuration->type) == 'teacher' ? 'selected' : '' }}>Teacher</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Months *</label>
                                    <input type="number" class="form-control @error('months') is-invalid @enderror" 
                                           name="months" value="{{ old('months', $packageDuration->months) }}" 
                                           min="1" max="60" step="1" required>
                                    @error('months')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Days</label>
                                    <input type="number" class="form-control @error('days') is-invalid @enderror" 
                                           name="days" value="{{ old('days', $packageDuration->days) }}" 
                                           min="1" max="9999">
                                    @error('days')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Actual Price (₹) *</label>
                                    <input type="number" class="form-control @error('actual_price') is-invalid @enderror" 
                                           name="actual_price" value="{{ old('actual_price', $packageDuration->actual_price) }}" 
                                           min="0" step="0.01" required>
                                    @error('actual_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Discount Price (₹)</label>
                                    <input type="number" class="form-control @error('discount_price') is-invalid @enderror" 
                                           name="discount_price" value="{{ old('discount_price', $packageDuration->discount_price) }}" 
                                           min="0" step="0.01">
                                    @error('discount_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @if($packageDuration->discount_price)
                                        <small class="text-success">{{ $packageDuration->discount_percentage }}% discount</small>
                                    @endif
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Sort Order</label>
                                    <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                           name="sort_order" value="{{ old('sort_order', $packageDuration->sort_order) }}" min="0">
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" 
                                               name="is_active" id="isActive" value="1" 
                                               {{ old('is_active', $packageDuration->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="isActive">
                                            Active
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Update Duration
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection