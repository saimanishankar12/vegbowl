@extends('Admin.dashboard')
@section('title','Admin | Categories')
@section('content')

<div class="container-fluid px-4">

    <h1 class="mt-4">Menu Categories</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">Categories</li>
    </ol>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-table me-1"></i>
                    Categories List
                </div>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i> Add New Category
                </a>
            </div>
        </div>

        <div class="card-body">
            @if(isset($categories) && $categories->count())
                <table id="datatablesSimple" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Items Count</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                        <tr>
                            <td>{{ $category->display_order }}</td>
                            <td>
                                
                                 <!-- <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" width="80" class="img-thumbnail"> -->
                                  <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" width="80" class="img-thumbnail">
                            </td>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td>
                                <span class="badge bg-info">{{ $category->items_count }} items</span>
                            </td>
                            <td>
                                <span class="badge {{ $category->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <!-- <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('admin.items.index', ['category_id' => $category->id]) }}" class="btn btn-sm btn-info" title="Manage Items">
                                        <i class="fas fa-list"></i>
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category and all its items?')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td> -->
                            <td>
    <div class="d-flex gap-2">
              <a href="{{ route('admin.items.index', ['category_id' => $category->id]) }}" class="btn btn-sm btn-success" title="Manage Items">View
            <i class="fas fa-eye"></i>
        </a>
        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-primary" title="Edit">Edit
            <i class="fas fa-edit"></i>
        </a>
  
        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category and all its items?')" title="Delete">Delete
                <i class="fas fa-trash"></i>
            </button>
        </form>
    </div>
</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    No categories found. Click "Add New Category" to get started.
                </div>
            @endif
        </div>
    </div>

</div>

@endsection