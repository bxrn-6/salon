@extends('layouts.app')

@section('title', 'Appointments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Appointments</h2>
    <a href="{{ route('appointments.create') }}" class="btn btn-primary">New Booking</a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer Name</th>
                <th>Service</th>
                <th>Date</th>
                <th>Time</th>
                <th>Price</th>
                <th>Payment Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointments as $appointment)
                <tr>
                    <td>{{ $appointment->id }}</td>
                    <td>{{ $appointment->customer_name }}</td>
                    <td>{{ $appointment->service->name }}</td>
                    <td>{{ $appointment->appointment_date->format('M d, Y') }}</td>
                    <td>{{ $appointment->appointment_time->format('H:i') }}</td>
                    <td>₱{{ number_format($appointment->price, 2) }}</td>
                    <td>
                        @if($appointment->payment)
                            <span class="badge bg-{{ $appointment->payment->status === 'paid' ? 'success' : 'warning' }}">
                                {{ ucfirst($appointment->payment->status) }}
                            </span>
                        @else
                            <span class="badge bg-secondary">Unpaid</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('appointments.show', $appointment) }}" class="btn btn-sm btn-info">View</a>
                        @if(!$appointment->payment)
                            <a href="{{ route('payments.create', $appointment) }}" class="btn btn-sm btn-success">Pay</a>
                        @endif
                        <form action="{{ route('appointments.destroy', $appointment) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No appointments found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
