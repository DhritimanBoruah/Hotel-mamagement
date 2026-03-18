@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Booking Details</h1>
            <p class="text-muted">View booking information</p>
        </div>
        <a href="{{ route('bookings.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Room</dt>
                <dd class="col-sm-9">{{ $booking->room->number ?? 'N/A' }}</dd>

                <dt class="col-sm-3">Customer</dt>
                <dd class="col-sm-9">{{ $booking->customer->name ?? 'N/A' }}</dd>

                <dt class="col-sm-3">Check-in</dt>
                <dd class="col-sm-9">{{ optional($booking->check_in)->format('Y-m-d') }}</dd>

                <dt class="col-sm-3">Check-out</dt>
                <dd class="col-sm-9">{{ optional($booking->check_out)->format('Y-m-d') }}</dd>

                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9">{{ ucfirst(str_replace('_', ' ', $booking->status)) }}</dd>
            </dl>
        </div>
    </div>
@endsection
