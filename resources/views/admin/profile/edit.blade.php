@extends('layouts.admin')

@section('title', 'Profile - Sahrish')
@section('page-title', 'My Profile')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="content-card">
            <div class="content-card-header">
                <h5><i class="fas fa-user-cog me-2" style="color:#c8506e;"></i>Update Profile</h5>
            </div>
            <div class="p-4">
                <form action="{{ route('admin.profile.update') }}" method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    <!-- Profile Photo -->
                    <div class="text-center mb-4">
                        <div style="position:relative; display:inline-block;">
                            @if($user->profile_photo)
                                <img src="{{ asset('storage/' . $user->profile_photo) }}"
                                     id="photoPreview"
                                     style="width:100px; height:100px; border-radius:50%;
                                            object-fit:cover; border:4px solid #fff0f3;">
                            @else
                                <div id="photoPlaceholder"
                                     style="width:100px; height:100px; border-radius:50%;
                                            background:linear-gradient(135deg,#c8506e,#8b2252);
                                            display:flex; align-items:center; justify-content:center;
                                            color:white; font-size:2rem; font-weight:700;
                                            border:4px solid #fff0f3;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <img id="photoPreview" src="" style="display:none; width:100px;
                                     height:100px; border-radius:50%; object-fit:cover;
                                     border:4px solid #fff0f3;">
                            @endif
                            <label for="photoInput"
                                   style="position:absolute; bottom:0; right:0;
                                          width:30px; height:30px; background:#c8506e;
                                          border-radius:50%; display:flex;
                                          align-items:center; justify-content:center;
                                          cursor:pointer; color:white; font-size:0.8rem;">
                                <i class="fas fa-camera"></i>
                            </label>
                        </div>
                        <input type="file" id="photoInput" name="photo"
                               accept="image/*" style="display:none;">
                        <div style="font-size:0.8rem; color:#888; margin-top:8px;">
                            Click camera icon to change photo
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Full Name *</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ $user->name }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Phone</label>
                            <input type="text" name="phone" class="form-control"
                                   value="{{ $user->phone }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" class="form-control"
                               value="{{ $user->email }}" disabled
                               style="background:#f9fafb;">
                        <small class="text-muted">Email cannot be changed</small>
                    </div>

                    <hr style="border-color:#f3f4f6; margin:25px 0;">
                    <h6 class="fw-bold mb-3">Change Password (optional)</h6>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Current Password</label>
                            <input type="password" name="old_password" class="form-control"
                                   placeholder="Current password">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">New Password</label>
                            <input type="password" name="new_password" class="form-control"
                                   placeholder="New password">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Confirm Password</label>
                            <input type="password" name="new_password_confirmation"
                                   class="form-control" placeholder="Confirm password">
                        </div>
                    </div>

                    <button type="submit" class="btn px-4"
                            style="background: linear-gradient(135deg, #c8506e, #8b2252);
                                   color:white; border-radius:10px; font-weight:600;
                                   padding:12px 30px;">
                        <i class="fas fa-save me-2"></i>Update Profile
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.getElementById('photoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('photoPreview');
            const placeholder = document.getElementById('photoPlaceholder');
            preview.src = e.target.result;
            preview.style.display = 'block';
            if (placeholder) placeholder.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endsection