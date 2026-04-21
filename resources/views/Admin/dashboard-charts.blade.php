@extends('Admin.dashboard')
@section('title','Admin | Dashboard')

@section('content')
<div class="container-fluid px-4">

    <h1 class="mt-4">Dashboard</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard Overview</li>
    </ol>

    <div class="row">

        <!-- Users -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-start border-primary border-4 shadow h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Users</div>
                        <div class="fs-4 fw-bold">{{ $userCount }}</div>
                    </div>
                    <i class="fas fa-users fa-2x text-primary"></i>
                </div>
            </div>
        </div>

        <!-- Contact -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-start border-success border-4 shadow h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Contact Inquiries</div>
                        <div class="fs-4 fw-bold">{{ $contactCount }}</div>
                    </div>
                    <i class="fas fa-envelope fa-2x text-success"></i>
                </div>
            </div>
        </div>

        <!-- Newsletter -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-start border-info border-4 shadow h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Newsletter Subscribers</div>
                        <div class="fs-4 fw-bold">{{ $newsletterCount }}</div>
                    </div>
                    <i class="fas fa-paper-plane fa-2x text-info"></i>
                </div>
            </div>
        </div>

        <!-- Event Catering -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-start border-warning border-4 shadow h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Event Catering</div>
                        <div class="fs-4 fw-bold">{{ $eventCateringCount }}</div>
                    </div>
                    <i class="fas fa-utensils fa-2x text-warning"></i>
                </div>
            </div>
        </div>

        <!-- Corporate Catering -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-start border-danger border-4 shadow h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Corporate Catering</div>
                        <div class="fs-4 fw-bold">{{ $corporateCateringCount }}</div>
                    </div>
                    <i class="fas fa-building fa-2x text-danger"></i>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection