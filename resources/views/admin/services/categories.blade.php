@extends('layouts.admin')

@section('title', 'Service Categories - Admin')
@section('page-title', 'Service Categories')

@section('content')

<div class="row">
    <!-- Add Category Form -->
    <div class="col-lg-4 mb-4">
        <div class="content-card">
            <div class="content-card-header">
                <h5><i class="fas fa-plus me-2" style="color:#c8506e;"></i>Add New Category</h5>
            </div>
            <div class="p-4">
                <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-600">Category Name *</label>
                        <input type="text" name="name" class="form-control"
                               placeholder="e.g. Hair Services" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Icon (Font Awesome class)</label>
                        <input type="text" name="icon" class="form-control"
                               placeholder="e.g. fas fa-cut">
                        <small class="text-muted">Visit fontawesome.com for icons</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Description</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Category description..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="is_active" id="is_active" checked>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>
                    <button type="submit" class="btn w-100"
                            style="background: linear-gradient(135deg, #c8506e, #8b2252);
                                   color: white; border-radius: 10px; padding: 11px; font-weight: 600;">
                        <i class="fas fa-plus me-2"></i>Add Category
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Categories List -->
    <div class="col-lg-8">
        <div class="content-card">
            <div class="content-card-header">
                <h5><i class="fas fa-list me-2" style="color:#c8506e;"></i>
                    All Categories ({{ $categories->count() }})
                </h5>
            </div>
            @if($categories->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-folder-open fa-3x mb-3" style="color:#ddd;"></i>
                    <p style="color:#888;">No categories yet. Add one!</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Icon</th>
                                <th>Services</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $category->name }}</strong></td>
                                <td>
                                    @if($category->icon)
                                        <i class="{{ $category->icon }}" style="color:#c8506e;"></i>
                                        <small class="text-muted ms-1">{{ $category->icon }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span style="background:#fff0f3; color:#c8506e;
                                                 padding:3px 10px; border-radius:20px;
                                                 font-size:0.8rem; font-weight:600;">
                                        {{ $category->services_count }}
                                    </span>
                                </td>
                                <td>
                                    @if($category->is_active)
                                        <span class="status-badge badge-approved">Active</span>
                                    @else
                                        <span class="status-badge badge-cancelled">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <!-- Edit Button - Modal trigger -->
                                    <button class="btn btn-sm"
                                            style="background:#eff6ff; color:#3b82f6;
                                                   border-radius:6px; border:none;"
                                            onclick="editCategory({{ $category->id }},
                                                     '{{ $category->name }}',
                                                     '{{ $category->icon }}',
                                                     '{{ $category->description }}',
                                                     {{ $category->is_active }})">
                                        <i class="fas fa-edit"></i>
                                    </button>

                                    <!-- Delete -->
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Delete this category?')">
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
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 15px; border: none;">
            <div class="modal-header" style="border-bottom: 1px solid #f3f4f6;">
                <h5 class="modal-title fw-bold">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-600">Category Name *</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Icon</label>
                        <input type="text" name="icon" id="edit_icon" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Description</label>
                        <textarea name="description" id="edit_description"
                                  class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">New Image (optional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox"
                               name="is_active" id="edit_is_active">
                        <label class="form-check-label" for="edit_is_active">Active</label>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #f3f4f6;">
                    <button type="button" class="btn btn-secondary rounded-3"
                            data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn rounded-3"
                            style="background: linear-gradient(135deg, #c8506e, #8b2252);
                                   color: white; font-weight: 600;">
                        Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
function editCategory(id, name, icon, description, isActive) {
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_icon').value = icon;
    document.getElementById('edit_description').value = description;
    document.getElementById('edit_is_active').checked = isActive == 1;
    document.getElementById('editForm').action = '/admin/categories/' + id;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
@endsection