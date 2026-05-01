@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-header">Services</div>
            <div class="card-body">
                <h5 class="card-title">{{ App\Models\Service::count() }}</h5>
                <p class="card-text">Total Services</p>
                <a href="{{ route('services.index') }}" class="btn btn-light">Manage Services</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">Appointments</div>
            <div class="card-body">
                <h5 class="card-title">{{ App\Models\Appointment::count() }}</h5>
                <p class="card-text">Total Bookings</p>
                <a href="{{ route('appointments.index') }}" class="btn btn-light">Manage Appointments</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-header">Payments</div>
            <div class="card-body">
                <h5 class="card-title">{{ App\Models\Payment::where('status', 'paid')->count() }}</h5>
                <p class="card-text">Paid Transactions</p>
                <a href="{{ route('payments.index') }}" class="btn btn-light">Manage Payments</a>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <h3>Welcome to Chikana Salon Management System</h3>
    <p>Libre gupit basta panit</p>
</div>
@endsection
