@extends('layouts.app')

@section('title', 'Clients')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2>Clients</h2>
        <a href="{{ route('clients.create') }}" style="height: 38px;" class="btn btn-success">Add Client</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped table-hover glass-card">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clients as $client)
                <tr>
                    <td>{{ $client->name }}</td>
                    <td>{{ $client->email }}</td>
                    <td>{{ $client->phone }}</td>
                    <td>{{ $client->address }}</td>
                    <td>
                        @if (auth()->user()->role === 'admin' || auth()->id() === $client->user_id)
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('clients.destroy', $client) }}" method="POST"
                                    onsubmit="return confirm('Delete this client?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No clients found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection
