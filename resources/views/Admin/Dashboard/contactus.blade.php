@extends('Admin.dashboard')
@section('title','Admin|Contact Us')
@section('content')
<div class="container-fluid px-4">

    <h1 class="mt-4">Contact Us Data</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">Contact Us</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Contact us Table
        </div>

        <div class="card-body">

            {{-- SAFETY CHECK --}}
            @if(isset($contact) && $contact->count())
            <table id="datatablesSimple" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($contact as $contactus)
                    <tr>
                        <td>{{ $contactus->full_name }}</td>
                        <td>{{ $contactus->email }}</td>
                        <td>{{ $contactus->message }}</td>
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


