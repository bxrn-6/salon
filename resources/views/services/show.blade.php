@extends('layouts.app')

@section('title', 'Service Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Service Details</h4>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>ID:</th>
                        <td>{{ $service->id }}</td>
                    </tr>
                    <tr>
                        <th>Name:</th>
                        <td>{{ $service->name }}</td>
                    </tr>
                    <tr>
                        <th>Price:</th>
                        <td>₱{{ number_format($service->price, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Duration:</th>
                        <td>{{ $service->duration }}</td>
                    </tr>
                    <tr>
                        <th>Description:</th>
                        <td>{{ $service->description ?? 'N/A' }}</td>
                    </tr>
                </table>

                <div class="mt-3">
                    <a href="{{ route('services.index') }}" class="btn btn-secondary">Back to List</a>
                    <a href="{{ route('services.edit', $service) }}" class="btn btn-warning">Edit</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
