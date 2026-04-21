@extends('Admin.dashboard')
@section('title','Admin|Event-Catering')
@section('content')
<div class="container-fluid px-4">

    <h1 class="mt-4">Event Catering Data</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">Event Catering</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Event Catering Table
        </div>

        <div class="card-body">

            {{-- SAFETY CHECK --}}
            @if(isset($event) && $event->count())
            <table id="datatablesSimple" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Event Type</th>
                        <th>Event Date</th>
                        <th>Event Time</th>
                        <th>Price Range</th>
                        <th>Event Quantity</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($event as $eventdata)
                    <tr>
                        <td>{{ $eventdata->event_name }}</td>
                        <td>{{ $eventdata->event_email }}</td>
                        <td>{{ $eventdata->event_phone }}</td>
                        <td>{{ $eventdata->event_type }}</td>
                        <td>{{ $eventdata->event_date }}</td>
                        <td>{{ $eventdata->event_time }}</td>
                        <td>{{ $eventdata->event_price_range }}</td>
                        <td>{{ $eventdata->event_quantity }}</td>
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


