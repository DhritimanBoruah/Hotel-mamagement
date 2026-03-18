@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Room Details</h1>
            <p class="text-muted">View room information</p>
        </div>
        <a href="{{ route('rooms.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Room Number</dt>
                <dd class="col-sm-9">{{ $room->number }}</dd>

                <dt class="col-sm-3">Room Type</dt>
                <dd class="col-sm-9">{{ $room->roomType->name ?? 'N/A' }}</dd>

                <dt class="col-sm-3">Price</dt>
                <dd class="col-sm-9">${{ number_format($room->price, 2) }}</dd>

                <dt class="col-sm-3">Capacity</dt>
                <dd class="col-sm-9">{{ $room->capacity }}</dd>

                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9">{{ ucfirst($room->status) }}</dd>
            </dl>
        </div>
    </div>
@endsection
