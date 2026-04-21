@extends('Layouts.app')

@section('content')
<div class="container text-center mt-5">
    <h1>🎉 Order Placed Successfully!</h1>

    <p>Your payment was successful.</p>
    <p>Thank you for ordering from <strong>VegBowl</strong>.</p>

    <a href="{{ route('home') }}" class="btn btn-success mt-4">
        Go to Home
    </a>
</div>
@endsection
