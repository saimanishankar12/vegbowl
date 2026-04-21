@extends('Admin.dashboard')
@section('title','Admin | Edit Item')
@section('content')

<div class="container-fluid px-4">

    <h1 class="mt-4">Edit Item</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.categories.index') }}">Categories</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.items.index', ['category_id' => $item->category_id]) }}">{{ $item->category->name }}</a>
        </li>
        <li class="breadcrumb-item active">Edit Item</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header bg-primary text-light">
            <i class="fas fa-edit me-1"></i>
            Edit Menu Item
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

            <form method="POST" action="{{ route('admin.items.update', $item->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Item Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $item->name) }}" required>
                </div>

                <div class="mb-3">
                    <label for="display_order" class="form-label">Display Order <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="display_order" name="display_order" value="{{ old('display_order', $item->display_order) }}" required min="1">
                </div>

                <!-- <div class="mb-3">
                    <div class="form-check">
                        <input type="hidden" name="is_active" value="0">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" {{ $item->is_active ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">
                            Active (Show on menu page)
                        </label>
                    </div>
                </div> -->
                <div class="mb-3">
    <div class="form-check">
        <!-- Hidden field (IMPORTANT) -->
        <input type="hidden" name="is_active" value="0">

        <input class="form-check-input"
               type="checkbox"
               id="is_active"
               name="is_active"
               value="1"
               {{ old('is_active', $item->is_active) ? 'checked' : '' }}>

        <label class="form-check-label" for="is_active">
            Active (Show on menu page)
        </label>
    </div>
</div>


                <hr>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i> Update Item
                    </button>
                    <a href="{{ route('admin.items.index', ['category_id' => $item->category_id]) }}" class="btn btn-danger">
                        <i class="fas fa-times me-1"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection