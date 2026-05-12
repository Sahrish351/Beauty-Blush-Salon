@extends('layouts.admin')

@section('title', 'Stylists - Admin')
@section('page-title', 'Manage Stylists')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <p style="color:#888; margin:0; font-size:0.9rem;">
        Total {{ $stylists->count() }} stylists
    </p>
    <a href="{{ route('admin.stylists.create') }}" class="btn"
       style="background: linear-gradient(135deg, #c8506e, #8b2252);
              color:white; border-radius:10px; font-weight:600;
              border:none; padding:10px 20px;">
        <i class="fas fa-plus me-2"></i>Add Stylist
    </a>
</div>

<div class="content-card">
    <div class="content-card-header">
        <h5><i class="fas fa-user-tie me-2" style="color:#c8506e;"></i>All Stylists</h5>
    </div>

    @if($stylists->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-user-tie fa-3x mb-3" style="color:#ddd;"></i>
            <p style="color:#888;">No stylists yet.</p>
            <a href="{{ route('admin.stylists.create') }}"
               style="background:#c8506e; color:white; padding:10px 25px;
                      border-radius:25px; text-decoration:none; font-weight:600;">
                Add First Stylist
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Specialization</th>
                        <th>Experience</th>
                        <th>At Home</th>
                        <th>At Salon</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stylists as $stylist)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($stylist->photo)
                                <img src="{{ asset('storage/' . $stylist->photo) }}"
                                     style="width:45px; height:45px; border-radius:50%;
                                            object-fit:cover;">
                            @else
                                <div style="width:45px; height:45px; background:linear-gradient(135deg,#c8506e,#8b2252);
                                            border-radius:50%; display:flex; align-items:center;
                                            justify-content:center; color:white; font-weight:700;">
                                    {{ strtoupper(substr($stylist->name, 0, 1)) }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $stylist->name }}</strong>
                            <div style="font-size:0.8rem; color:#888;">{{ $stylist->email }}</div>
                        </td>
                        <td>{{ $stylist->specialization ?? '-' }}</td>
                        <td>{{ $stylist->experience_years }} yrs</td>
                        <td>
                            @if($stylist->available_at_home)
                                <span class="status-badge badge-approved">Yes</span>
                            @else
                                <span class="status-badge badge-cancelled">No</span>
                            @endif
                        </td>
                        <td>
                            @if($stylist->available_at_salon)
                                <span class="status-badge badge-approved">Yes</span>
                            @else
                                <span class="status-badge badge-cancelled">No</span>
                            @endif
                        </td>
                        <td>
                            @if($stylist->is_active)
                                <span class="status-badge badge-approved">Active</span>
                            @else
                                <span class="status-badge badge-cancelled">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.stylists.edit', $stylist->id) }}"
                               class="btn btn-sm"
                               style="background:#eff6ff; color:#3b82f6;
                                      border-radius:6px; border:none;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.stylists.destroy', $stylist->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this stylist?')">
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