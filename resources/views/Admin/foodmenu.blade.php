@extends('Admin.dashboard')
@section('title','Admin | Edit Menu')
@section('content')

<div class="container-fluid px-4">

    <h1 class="mt-4">Menu Management</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">Edit Menu</li>
    </ol>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- SAFETY CHECK --}}
    @if(isset($categories) && $categories->count())

        @foreach($categories as $category)
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-utensils me-1"></i>
                    {{ $category->name }}
                </div>

                <div class="card-body">
                    
                    {{-- EDIT CATEGORY NAME --}}
                    <div class="mb-4 p-3 bg-light rounded">
                        <h6 class="fw-bold mb-3">Edit Category Name</h6>
                        <form method="POST" action="{{ route('admin.category.update', $category->id) }}" class="row g-3">
                            @csrf
                            <div class="col-md-8">
                                <input type="text" name="name" class="form-control" value="{{ $category->name }}" required placeholder="Category Name">
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-save me-1"></i> Update Heading
                                </button>
                            </div>
                        </form>
                    </div>

                    <hr>

                    {{-- MENU ITEMS --}}
                    <h6 class="fw-bold mb-3">Menu Items</h6>
                    
                    @if($category->items->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="60%">Item Name</th>
                                        <th width="40%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($category->items as $item)
                                        <tr>
                                            <td>
                                                <form method="POST" action="{{ route('admin.item.update', $item->id) }}" class="d-flex align-items-center gap-2">
                                                    @csrf
                                                    <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
                                                    <button type="submit" class="btn btn-sm btn-success text-nowrap">
                                                        <i class="fas fa-check"></i> Update
                                                    </button>
                                                </form>
                                            </td>
                                            <td>
                                                <form method="POST" action="{{ route('admin.item.delete', $item->id) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this item?')">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>No items found in this category.
                        </div>
                    @endif

                    {{-- ADD NEW ITEM --}}
                    <div class="mt-4 p-3 bg-light rounded border border-primary">
                        <h6 class="fw-bold mb-3 text-primary">
                            <i class="fas fa-plus-circle me-1"></i> Add New Item
                        </h6>
                        <form method="POST" action="{{ route('admin.item.add') }}" class="row g-3">
                            @csrf
                            <input type="hidden" name="category_id" value="{{ $category->id }}">
                            <div class="col-md-8">
                                <input type="text" name="name" class="form-control" placeholder="Enter new item name" required>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-plus me-1"></i> Add Item
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        @endforeach

    @else
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle me-2"></i>
            No menu categories found. Please add categories first.
        </div>
    @endif

</div>

<style>
    /* Additional styling for better UX */
    .card-header {
        font-weight: 600;
        font-size: 1.1rem;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .btn-sm {
        padding: 0.25rem 0.75rem;
    }
    
    .form-control:focus {
        border-color: #4CAF50;
        box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
    }
    
    .bg-light {
        background-color: #f8f9fa !important;
    }
    
    .border-primary {
        border-color: #0d6efd !important;
    }
</style>

@endsection