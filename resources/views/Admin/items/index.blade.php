@extends('Admin.dashboard')
@section('title','Admin | Manage Items')
@section('content')

<div class="container-fluid px-4">

    <h1 class="mt-4">Manage Items: {{ $category->name }}</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('admin.categories.index') }}">Categories</a>
        </li>
        <li class="breadcrumb-item active">{{ $category->name }}</li>
    </ol>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ADD NEW ITEM FORM --}}
    <div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <i class="fas fa-plus-circle me-1"></i>
        Add New Item
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.items.store') }}">
            @csrf
            <input type="hidden" name="category_id" value="{{ $category->id }}">
            
            <div class="row g-3">
                <div class="col-md-5">
                    <input type="text" name="name" class="form-control" placeholder="Item name (e.g., Paneer Butter Masala)" required>
                </div>
                <div class="col-md-3">
                    <input type="number" name="display_order" class="form-control" value="1" min="1" placeholder="Order" required>
                </div>
                <div class="col-md-2">
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active_new" value="1" checked>
                        <label class="form-check-label" for="is_active_new">Active</label>
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-plus me-1"></i> Add
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>  
    <!-- <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-plus-circle me-1"></i>
            Add New Item
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.items.store') }}">
                @csrf
                <input type="hidden" name="category_id" value="{{ $category->id }}">
                
                <div class="row g-3">
                    <div class="col-md-5">
                        <input type="text" name="name" class="form-control" placeholder="Item name (e.g., Paneer Butter Masala)" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="display_order" class="form-control" value="1" min="1" placeholder="Order" required>
                    </div>
                    <div class="col-md-2">
                        <div class="form-check mt-2">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active_new" checked>
                            <label class="form-check-label" for="is_active_new">Active</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-plus me-1"></i> Add
                        </button>
                    </div>
                </div>
            </form>
        </div> -->
   

    {{-- ITEMS LIST --}}
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-list me-1"></i>
            Current Items
        </div>
        <div class="card-body">
            @if($items->count() > 0)
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th width="10%">Order</th>
                            <th width="50%">Name</th>
                            <th width="15%">Status</th>
                            <th width="25%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                            @foreach($items as $item)
                            <tr>
                                <td>{{ $item->display_order }}</td>
                                <td>{{ $item->name }}</td>
                                <td>
                                <span class="badge {{ $item->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $item->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.items.edit', $item->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.items.destroy', $item->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this item?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    No items added yet. Use the form above to add items.
                </div>
            @endif
        </div>
    </div>

    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i> Back to Categories
    </a>

</div>

@endsection