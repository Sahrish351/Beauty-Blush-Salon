@extends('layouts.admin')

@section('title', 'Edit Stylist - Admin')
@section('page-title', 'Edit Stylist')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="content-card">
            <div class="content-card-header">
                <h5><i class="fas fa-edit me-2" style="color:#c8506e;"></i>Edit Stylist</h5>
                <a href="{{ route('admin.stylists') }}"
                   style="color:#888; text-decoration:none; font-size:0.875rem;">
                    <i class="fas fa-arrow-left me-1"></i>Back
                </a>
            </div>
            <div class="p-4">
                <form action="{{ route('admin.stylists.update', $stylist->id) }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Full Name *</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ $stylist->name }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Email *</label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ $stylist->email }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Phone</label>
                            <input type="text" name="phone" class="form-control"
                                   value="{{ $stylist->phone }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Specialization</label>
                            <input type="text" name="specialization" class="form-control"
                                   value="{{ $stylist->specialization }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Experience (Years)</label>
                            <input type="number" name="experience_years" class="form-control"
                                   value="{{ $stylist->experience_years }}" min="0">
                        </div>

                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Rating (0-5)</label>
                            <input type="number"
                            name="rating"
                            class="form-control"
                            value="{{ $stylist->rating }}"
                            min="0"
                            max="5"
                            step="0.1"
                            placeholder="4.5">
                            <small class="text-muted">Enter rating between 0 and 5</small>
                        </div>


                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Photo</label>
                            @if($stylist->photo)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $stylist->photo) }}"
                                         style="width:60px; height:60px; border-radius:50%;
                                                object-fit:cover;">
                                    <small class="text-muted d-block">Current photo</small>
                                </div>
                            @endif
                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Bio</label>
                        <textarea name="bio" class="form-control"
                                  rows="3">{{ $stylist->bio }}</textarea>
                    </div>

                    <div class="p-3 mb-4"
                         style="background:#f9fafb; border-radius:12px;">
                        <h6 class="fw-bold mb-3">Availability & Status</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                           name="available_at_salon" id="available_at_salon"
                                           {{ $stylist->available_at_salon ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold"
                                           for="available_at_salon">
                                        <i class="fas fa-store me-1" style="color:#c8506e;"></i>
                                        At Salon
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                           name="available_at_home" id="available_at_home"
                                           {{ $stylist->available_at_home ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold"
                                           for="available_at_home">
                                        <i class="fas fa-home me-1" style="color:#c8506e;"></i>
                                        At Home
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                           name="is_active" id="is_active"
                                           {{ $stylist->is_active ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold" for="is_active">
                                        <i class="fas fa-check-circle me-1"
                                           style="color:#10b981;"></i>
                                        Active
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn px-4"
                                style="background: linear-gradient(135deg, #c8506e, #8b2252);
                                       color:white; border-radius:10px; font-weight:600;
                                       padding:12px 30px;">
                            <i class="fas fa-save me-2"></i>Update Stylist
                        </button>
                        <a href="{{ route('admin.stylists') }}" class="btn px-4"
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