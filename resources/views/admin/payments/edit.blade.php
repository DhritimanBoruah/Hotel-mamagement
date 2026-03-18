@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Edit Payment</h1>
            <p class="text-muted">Update payment details</p>
        </div>
        <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('payments.update', $payment) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Booking</label>
                        <select name="booking_id" class="form-select @error('booking_id') is-invalid @enderror">
                            <option value="">Select booking</option>
                            @foreach ($bookings as $booking)
                                <option value="{{ $booking->id }}" {{ old('booking_id', $payment->booking_id) == $booking->id ? 'selected' : '' }}>
                                    #{{ $booking->id }} - Room {{ $booking->room->number ?? 'N/A' }}
                                </option>
                            @endforeach
                        </select>
                        @error('booking_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Amount</label>
                        <input type="number" step="0.01" name="amount" value="{{ old('amount', $payment->amount) }}" class="form-control @error('amount') is-invalid @enderror">
                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            @foreach (['unpaid','partial','paid','refunded'] as $status)
                                <option value="{{ $status }}" {{ old('status', $payment->status) == $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Method</label>
                        <input type="text" name="method" value="{{ old('method', $payment->method) }}" class="form-control @error('method') is-invalid @enderror">
                        @error('method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Reference</label>
                        <input type="text" name="reference" value="{{ old('reference', $payment->reference) }}" class="form-control @error('reference') is-invalid @enderror">
                        @error('reference')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Update Payment</button>
                </div>
            </form>
        </div>
    </div>
@endsection
