@extends('layouts.app')

@section('title', 'Process Payment')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Process Payment</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h5>Booking Details</h5>
                    <p><strong>Customer:</strong> {{ $appointment->customer_name }}</p>
                    <p><strong>Service:</strong> {{ $appointment->service->name }}</p>
                    <p><strong>Amount Due:</strong> ₱{{ number_format($appointment->price, 2) }}</p>
                </div>

                <form method="POST" action="{{ route('payments.store', $appointment) }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="amount" class="form-label">Payment Amount</label>
                        <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" 
                               id="amount" name="amount" value="{{ $appointment->price }}" required>
                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-success">Process Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
