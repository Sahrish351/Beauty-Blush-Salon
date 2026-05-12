@extends('layouts.admin')

@section('title', 'Edit Service - Admin')
@section('page-title', 'Edit Service')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="content-card">
            <div class="content-card-header">
                <h5><i class="fas fa-edit me-2" style="color:#c8506e;"></i>Edit Service</h5>
                <a href="{{ route('admin.services') }}"
                   style="color:#888; text-decoration:none; font-size:0.875rem;">
                    <i class="fas fa-arrow-left me-1"></i>Back
                </a>
            </div>
            <div class="p-4">
                <form action="{{ route('admin.services.update', $service->id) }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Category *</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ $service->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Service Name *</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ $service->name }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control"
                                  rows="3">{{ $service->description }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">At Salon Price (Rs.) *</label>
                            <input type="number" name="at_salon_price" class="form-control"
                                   value="{{ $service->at_salon_price }}"
                                   min="0" step="0.01" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">At Home Price (Rs.) *</label>
                            <input type="number" name="at_home_price" class="form-control"
                                   value="{{ $service->at_home_price }}"
                                   min="0" step="0.01" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Duration (minutes) *</label>
                            <input type="number" name="duration_minutes" class="form-control"
                                   value="{{ $service->duration_minutes }}"
                                   min="15" step="15" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Service Image</label>
                        @if($service->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $service->image) }}"
                                     style="width:80px; height:80px; border-radius:10px;
                                            object-fit:cover;">
                                <small class="text-muted d-block mt-1">Current image</small>
                            </div>
                        @endif
                        <input type="file" name="image" class="form-control"
                               accept="image/*" id="imageInput">
                    </div>

                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="is_active" id="is_active"
                                   {{ $service->is_active ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="is_active">
                                Active
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn px-4"
                                style="background: linear-gradient(135deg, #c8506e, #8b2252);
                                       color:white; border-radius:10px; font-weight:600;
                                       padding:12px 30px;">
                            <i class="fas fa-save me-2"></i>Update Service
                        </button>
                        <a href="{{ route('admin.services') }}"
                           class="btn px-4"
                           style="background:#f3f4f6; color:#555; border-radius:10px;
                                  font-weight:600; padding:12px 30px; border:none;">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection