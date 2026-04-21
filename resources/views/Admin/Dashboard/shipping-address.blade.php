@extends('Admin.dashboard')

@section('content')
<div class="container-fluid px-4">

    <h1 class="mt-4">Shipping Address Data</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">Shipping Address</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
         Shipping Address
        </div>

        <div class="card-body">

            {{-- SAFETY CHECK --}}
            @if(isset($address) && $address->count())
            <table id="datatablesSimple" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                         <th>Phone</th>
                        <th>City</th>
                        <th>Address</th>
                         <th>Zip code</th>
                        
                    </tr>
                </thead>

                <tbody>
                    @foreach($address as $address_data)
                    <tr>
                        <td>{{ $address_data->first_name }}</td>
                        <td>{{ $address_data->last_name }}</td>
                        <td>{{$address_data->email}}</td>
                         <td>{{ $address_data->phone }}</td>
                        <td>{{ $address_data->city }}</td>
                        <td>{{$address_data->address}}</td>
                          <td>{{$address_data->zipcode}}</td>
                        
                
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


