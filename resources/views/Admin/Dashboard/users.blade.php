@extends('Admin.dashboard')

@section('content')
<div class="container-fluid px-4">

    <h1 class="mt-4">Users Data</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">Users</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Users Table
        </div>

        <div class="card-body">

            {{-- SAFETY CHECK --}}
            @if(isset($user) && $user->count())
            <table id="datatablesSimple" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        
                    </tr>
                </thead>

                <tbody>
                    @foreach($user as $user_data)
                    <tr>
                        <td>{{ $user_data->name }}</td>
                        <td>{{ $user_data->email }}</td>
                        <td>{{$user_data->mobile}}</td>
                
                    </tr>
                    @endforeach
                </tbody>
            </table>

            @else
                <div class="alert alert-warning">
                    No event catering data found.
                </div>
            @endif

        </div>
    </div>

</div>
@endsection


