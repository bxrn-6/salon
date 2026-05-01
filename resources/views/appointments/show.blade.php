@extends('layouts.app')

@section('title', 'Booking Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Booking Details</h4>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>Booking ID:</th>
                        <td>{{ $appointment->id }}</td>
                    </tr>
                    <tr>
                        <th>Customer Name:</th>
                        <td>{{ $appointment->customer_name }}</td>
                    </tr>
                    <tr>
                        <th>Contact:</th>
                        <td>{{ $appointment->customer_contact }}</td>
                    </tr>
                    <tr>
                        <th>Service:</th>
                        <td>{{ $appointment->service->name }}</td>
                    </tr>
                    <tr>
                        <th>Date:</th>
                        <td>{{ $appointment->appointment_date->format('F d, Y') }}</td>
                    </tr>
                    <tr>
                        <th>Time:</th>
                        <td>{{ $appointment->appointment_time->format('H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Price:</th>
                        <td>₱{{ number_format($appointment->price, 2) }}</td>
                    </tr>
                    @if($appointment->payment)
                    <tr>
                        <th>Payment Status:</th>
                        <td>
                            <span class="badge bg-{{ $appointment->payment->status === 'paid' ? 'success' : 'warning' }}">
                                {{ ucfirst($appointment->payment->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Payment Date:</th>
                        <td>{{ $appointment->payment->payment_date ? $appointment->payment->payment_date->format('F d, Y H:i') : 'N/A' }}</td>
                    </tr>
                    @else
                    <tr>
                        <th>Payment Status:</th>
                        <td><span class="badge bg-secondary">Unpaid</span></td>
                    </tr>
                    @endif
                </table>

                <div class="mt-3">
                    <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Back to List</a>
                    @if(!$appointment->payment)
                        <a href="{{ route('payments.create', $appointment) }}" class="btn btn-success">Process Payment</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
