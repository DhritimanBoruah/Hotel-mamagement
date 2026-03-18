@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Payment Details</h1>
            <p class="text-muted">View payment information</p>
        </div>
        <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Booking</dt>
                <dd class="col-sm-9">#{{ $payment->booking_id }}</dd>

                <dt class="col-sm-3">Amount</dt>
                <dd class="col-sm-9">${{ number_format($payment->amount, 2) }}</dd>

                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9">{{ ucfirst($payment->status) }}</dd>

                <dt class="col-sm-3">Method</dt>
                <dd class="col-sm-9">{{ $payment->method ?? '-' }}</dd>

                <dt class="col-sm-3">Reference</dt>
                <dd class="col-sm-9">{{ $payment->reference ?? '-' }}</dd>
            </dl>
        </div>
    </div>
@endsection
