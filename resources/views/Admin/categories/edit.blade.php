@extends('Admin.dashboard')
@section('title','Admin | Edit Category')
@section('content')

<div class="container-fluid px-4">

    <h1 class="mt-4">Edit Category</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.categories.index') }}">Categories</a>
        </li>
        <li class="breadcrumb-item active">Edit Category</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header bg-dark text-light">
            <i class="fas fa-edit me-1"></i>
            Edit Menu Category
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $category->name) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="display_order" class="form-label">Display Order <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="display_order" name="display_order" value="{{ old('display_order', $category->display_order) }}" required min="1">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Image</label><br>
                    <!-- <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="img-thumbnail" style="max-width: 200px;">
                </div> -->
                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" width="80" class="img-thumbnail">
                 <!-- <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" width="80" class="img-thumbnail"> -->

                <div class="mb-3">
                    <label for="image" class="form-label">Change Image (Optional)</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                  <small class="text-danger">
                  The maximum allowed image size is 3 MB. Accepted formats: JPEG, JPG, PNG, and WebP.
                 </small>
                    <!-- <small class="text-muted">Leave empty to keep current image</small> -->
                </div>

                <!-- <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" {{ $category->is_active ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            Active (Show on menu page)
                        </label>
                    </div>
                </div> -->
                <div class="mb-3">
    <!-- Always send 0 if unchecked -->
    <input type="hidden" name="is_active" value="0">

    <div class="form-check">
        <input class="form-check-input"
               type="checkbox"
               id="is_active"
               name="is_active"
               value="1"
               {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
        <label class="form-check-label" for="is_active">
            Active (Show on menu page)
        </label>
    </div>
</div>


                <hr>

                <div class="d-flex gap-2">
                      <a href="{{ route('admin.categories.index') }}" class="btn btn-info">
                        Back to category
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i> Update Category
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i> Cancel
                    </a>
                   
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    // Preview image before upload
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                let preview = document.getElementById('imagePreview');
                if (!preview) {
                    preview = document.createElement('img');
                    preview.id = 'imagePreview';
                    preview.style.maxWidth = '200px';
                    preview.style.marginTop = '10px';
                    preview.className = 'img-thumbnail';
                    document.getElementById('image').parentElement.appendChild(preview);
                }
                preview.src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
</script>

@endsection