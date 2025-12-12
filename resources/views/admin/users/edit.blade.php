@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

    <h2>Edit User</h2>

    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="glass-card p-4">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
        </div>
        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-select" required>
                <option value="admin" @if ($user->role == 'admin') selected @endif>Admin</option>
                <option value="user" @if ($user->role == 'user') selected @endif>User</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-select" required>
                <option value="active" @if ($user->status == 'active') selected @endif>Active</option>
                <option value="inactive" @if ($user->status == 'inactive') selected @endif>Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Update User</button>
    </form>
@endsection
