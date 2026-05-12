@extends('layouts.client')

@section('title', 'My Profile')
@section('page-title', 'My Profile')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="custom-table p-4">
            <h5 style="font-weight:700; color:#1a1a2e; margin-bottom:25px;">
                <i class="fas fa-user-edit me-2" style="color:#c8506e;"></i>
                Update Profile
            </h5>

            <form action="{{ route('client.profile.update') }}" method="POST"
                  enctype="multipart/form-data">
                @csrf

                <!-- Photo -->
                <div class="text-center mb-4">
                    <div style="position:relative; display:inline-block;">
                        @if($user->profile_photo)
                            <img src="{{ asset('storage/' . $user->profile_photo) }}"
                                 id="photoPreview"
                                 style="width:90px; height:90px; border-radius:50%;
                                        object-fit:cover; border:4px solid #fff0f3;">
                        @else
                            <div id="photoPlaceholder"
                                 style="width:90px; height:90px; border-radius:50%;
                                        background:linear-gradient(135deg,#c8506e,#8b2252);
                                        display:flex; align-items:center; justify-content:center;
                                        color:white; font-size:2rem; font-weight:700;
                                        border:4px solid #fff0f3;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <img id="photoPreview" src="" style="display:none; width:90px;
                                 height:90px; border-radius:50%; object-fit:cover;
                                 border:4px solid #fff0f3;">
                        @endif
                        <label for="photoInput"
                               style="position:absolute; bottom:0; right:0;
                                      width:28px; height:28px; background:#c8506e;
                                      border-radius:50%; display:flex;
                                      align-items:center; justify-content:center;
                                      cursor:pointer; color:white; font-size:0.75rem;">
                            <i class="fas fa-camera"></i>
                        </label>
                    </div>
                    <input type="file" id="photoInput" name="photo"
                           accept="image/*" style="display:none;">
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
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Address</label>
                    <textarea name="address" class="form-control" rows="2"
                              placeholder="Your home address...">{{ $user->address }}</textarea>
                </div>

                <hr style="border-color:#f3f4f6; margin:20px 0;">
                <h6 class="fw-bold mb-3">Change Password (optional)</h6>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Current Password</label>
                        <input type="password" name="old_password" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">New Password</label>
                        <input type="password" name="new_password" class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Confirm</label>
                        <input type="password" name="new_password_confirmation"
                               class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn"
                        style="background:linear-gradient(135deg,#c8506e,#8b2252);
                               color:white; border-radius:10px; font-weight:600;
                               padding:12px 30px;">
                    <i class="fas fa-save me-2"></i>Update Profile
                </button>
            </form>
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