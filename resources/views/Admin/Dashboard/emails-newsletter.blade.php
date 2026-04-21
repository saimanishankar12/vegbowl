@extends('Admin.dashboard')
@section('title','Admin|Emails & Newsletters')
@section('content')
<div class="container-fluid px-4">

    <h1 class="mt-4">Emails & Newsletters Data</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">Emails & Newsletters Data</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
           Emails & Newsletters Data
        </div>

        <div class="card-body">

            {{-- SAFETY CHECK --}}
            @if(isset($email_newsletters) && $email_newsletters->count())
            <table id="datatablesSimple" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                   
                    </tr>
                </thead>

                <tbody>
                    @foreach($email_newsletters as $email_newsletter_data)
                    <tr>
                        <td>{{ $email_newsletter_data->name }}</td>
                        <td>{{ $email_newsletter_data->email }}</td>
                        <td>{{$email_newsletter_data->phone}}</td>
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


