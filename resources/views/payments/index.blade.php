@extends('layouts.app')

@section('title', 'Payments')

@section('content')
<h2>Payment History</h2>

<div class="table-responsive mt-4">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Appointment ID</th>
                <th>Customer</th>
                <th>Service</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Payment Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td>{{ $payment->id }}</td>
                    <td>{{ $payment->appointment->id }}</td>
                    <td>{{ $payment->appointment->customer_name }}</td>
                    <td>{{ $payment->appointment->service->name }}</td>
                    <td>₱{{ number_format($payment->amount, 2) }}</td>
                    <td>
                        <span class="badge bg-{{ $payment->status === 'paid' ? 'success' : 'warning' }}">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </td>
                    <td>{{ $payment->payment_date ? $payment->payment_date->format('M d, Y H:i') : 'N/A' }}</td>
                    <td>
                        @if($payment->status === 'unpaid')
                            <form action="{{ route('payments.updateStatus', $payment) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="paid">
                                <button type="submit" class="btn btn-sm btn-success">Mark Paid</button>
                            </form>
                        @else
                            <form action="{{ route('payments.updateStatus', $payment) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="unpaid">
                                <button type="submit" class="btn btn-sm btn-warning">Mark Unpaid</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No payment records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
