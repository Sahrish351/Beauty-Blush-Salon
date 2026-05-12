@extends('layouts.admin')

@section('title', 'Services - Admin')
@section('page-title', 'Manage Services')

@section('content')

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p style="color:#888; margin:0; font-size:0.9rem;">
            Total {{ $services->count() }} services
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.categories') }}" class="btn"
           style="background:#eff6ff; color:#3b82f6; border-radius:10px;
                  font-weight:600; border:none; padding:10px 20px;">
            <i class="fas fa-folder me-2"></i>Categories
        </a>
        <a href="{{ route('admin.services.create') }}" class="btn"
           style="background: linear-gradient(135deg, #c8506e, #8b2252);
                  color:white; border-radius:10px; font-weight:600;
                  border:none; padding:10px 20px;">
            <i class="fas fa-plus me-2"></i>Add Service
        </a>
    </div>
</div>

<!-- Services Table -->
<div class="content-card">
    <div class="content-card-header">
        <h5><i class="fas fa-spa me-2" style="color:#c8506e;"></i>All Services</h5>
    </div>
    @if($services->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-spa fa-3x mb-3" style="color:#ddd;"></i>
            <p style="color:#888;">No services yet.</p>
            <a href="{{ route('admin.services.create') }}"
               style="background:#c8506e; color:white; padding:10px 25px;
                      border-radius:25px; text-decoration:none; font-weight:600;">
                Add First Service
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Salon Price</th>
                        <th>Home Price</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $service)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($service->image)
                                <img src="{{ asset('storage/' . $service->image) }}"
                                     style="width:45px; height:45px; border-radius:8px;
                                            object-fit:cover;">
                            @else
                                <div style="width:45px; height:45px; background:#f8e8ec;
                                            border-radius:8px; display:flex;
                                            align-items:center; justify-content:center;">
                                    <i class="fas fa-spa" style="color:#c8506e;"></i>
                                </div>
                            @endif
                        </td>
                        <td><strong>{{ $service->name }}</strong></td>
                        <td>
                            <span style="background:#f0f9ff; color:#0369a1; padding:3px 10px;
                                         border-radius:20px; font-size:0.8rem;">
                                {{ $service->category->name ?? 'N/A' }}
                            </span>
                        </td>
                        <td style="color:#10b981; font-weight:600;">
                            Rs. {{ number_format($service->at_salon_price) }}
                        </td>
                        <td style="color:#f59e0b; font-weight:600;">
                            Rs. {{ number_format($service->at_home_price) }}
                        </td>
                        <td>{{ $service->duration_minutes }} min</td>
                        <td>
                            @if($service->is_active)
                                <span class="status-badge badge-approved">Active</span>
                            @else
                                <span class="status-badge badge-cancelled">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.services.edit', $service->id) }}"
                               class="btn btn-sm"
                               style="background:#eff6ff; color:#3b82f6;
                                      border-radius:6px; border:none;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.services.destroy', $service->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this service?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm"
                                        style="background:#fee2e2; color:#dc2626;
                                               border-radius:6px; border:none;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection