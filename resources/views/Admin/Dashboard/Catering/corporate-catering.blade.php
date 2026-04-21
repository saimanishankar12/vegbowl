@extends('Admin.dashboard')
@section('title','Admin|Corporate-Catering')
@section('content')
<div class="container-fluid px-4">

    <h1 class="mt-4">Corporate Catering Data</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">Corporate Catering</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Corporate Catering Table
        </div>

        <div class="card-body">

            {{-- SAFETY CHECK --}}
            @if(isset($corporate) && $corporate->count())
            <table id="datatablesSimple" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Price Range</th>
                        <th>Quantity</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($corporate as $cordata)
                    <tr>
                        <td>{{ $cordata->names }}</td>
                        <td>{{ $cordata->email }}</td>
                        <td>{{ $cordata->phone }}</td>
                        <td>{{ $cordata->date }}</td>
                        <td>{{ $cordata->time }}</td>
                        <td>{{ $cordata->price_range }}</td>
                        <td>{{ $cordata->quantity }}</td>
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


