@extends('layouts.app')

@section('title', 'Services')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Services</h2>
    <a href="{{ route('services.create') }}" class="btn btn-primary">Add New Service</a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Duration</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $service)
                <tr>
                    <td>{{ $service->id }}</td>
                    <td>{{ $service->name }}</td>
                    <td>₱{{ number_format($service->price, 2) }}</td>
                    <td>{{ $service->duration }}</td>
                    <td>{{ $service->description ?? '-' }}</td>
                    <td>
                        <a href="{{ route('services.show', $service) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('services.destroy', $service) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No services found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
