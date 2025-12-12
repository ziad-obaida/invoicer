@extends('layouts.app')

@section('title', 'Add Client')

@section('content')
    <h2>Add Client</h2>

    <form id="client-form" method="POST" action="{{ route('clients.store') }}" class="glass-card p-4">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control">
        </div>
        <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Save Client</button>
        <a href="{{ route('clients.index') }}" class="btn btn-secondary">Cancel</a>
    </form>

    <div id="client-message" class="mt-3"></div>

@endsection

@section('scripts')
    <script>
        $('#client-form').submit(function(e) {
            e.preventDefault();
            let formData = $(this).serialize();

            $.ajax({
                url: "{{ route('clients.store') }}",
                type: "POST",
                data: formData,
                success: function(response) {
                    $('#client-message').html(
                        '<div class="alert alert-success">Client created successfully!</div>');
                    $('#client-form')[0].reset();
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON.errors;
                    let errorHtml = '<div class="alert alert-danger"><ul>';
                    $.each(errors, function(key, value) {
                        errorHtml += '<li>' + value[0] + '</li>';
                    });
                    errorHtml += '</ul></div>';
                    $('#client-message').html(errorHtml);
                }
            });
        });
    </script>
@endsection
