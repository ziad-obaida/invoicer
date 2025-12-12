@extends('layouts.app')

@section('title', 'Edit Invoice')

@section('content')
    <h2>Edit Invoice #{{ $invoice->invoice_number }}</h2>

    <form id="invoice-form" action="{{ route('invoices.update', $invoice) }}" method="POST" class="glass-card p-4">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Client</label>
            <select name="client_id" class="form-control" required>
                <option value="">Select Client</option>
                @foreach ($clients as $client)
                    <option value="{{ $client->id }}" {{ $invoice->client_id == $client->id ? 'selected' : '' }}>
                        {{ $client->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Invoice Date</label>
            <input type="date" name="invoice_date" class="form-control" value="{{ $invoice->invoice_date }}" required>
        </div>

        <div class="mb-3">
            <label>Due Date</label>
            <input type="date" name="due_date" class="form-control" value="{{ $invoice->due_date }}" required>
        </div>

        <h5>Items</h5>
        <div id="items-container">
            @foreach ($invoice->items as $index => $item)
                <div class="item-row mb-2 d-flex gap-2">
                    <input type="text" name="items[{{ $index }}][description]" class="form-control"
                        placeholder="Description" value="{{ $item->description }}" required>
                    <input type="number" name="items[{{ $index }}][quantity]" class="form-control"
                        placeholder="Quantity" value="{{ $item->quantity }}" required>
                    <input type="number" name="items[{{ $index }}][price]" class="form-control" placeholder="Price"
                        step="0.01" value="{{ $item->price }}" required>
                    <button type="button" class="btn btn-danger remove-item">X</button>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-secondary" id="add-item">Add Item</button>

        <button type="submit" class="btn btn-success">Update Invoice</button>
        <a href="{{ route('invoices.index') }}" class="btn btn-secondary">Cancel</a>
    </form>

    <div id="invoice-message" class="mt-3"></div>
@endsection

@section('scripts')
    <script>
        let itemIndex = {{ $invoice->items->count() }};
        document.getElementById('add-item').addEventListener('click', function() {
            const container = document.getElementById('items-container');
            const row = document.createElement('div');
            row.classList.add('item-row', 'mb-2', 'd-flex', 'gap-2');
            row.innerHTML = `
        <input type="text" name="items[${itemIndex}][description]" class="form-control" placeholder="Description" required>
        <input type="number" name="items[${itemIndex}][quantity]" class="form-control" placeholder="Quantity" required>
        <input type="number" name="items[${itemIndex}][price]" class="form-control" placeholder="Price" step="0.01" required>
        <button type="button" class="btn btn-danger remove-item">X</button>
    `;
            container.appendChild(row);
            itemIndex++;
        });

        // Remove item
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-item')) {
                e.target.parentElement.remove();
            }
        });

        // AJAX submission
        $('#invoice-form').submit(function(e) {
            e.preventDefault();
            let formData = $(this).serialize();

            $.ajax({
                url: $(this).attr('action'),
                type: $(this).attr('method'),
                data: formData,
                success: function(response) {
                    $('#invoice-message').html('<div class="alert alert-success">' + response.message +
                        '</div>');
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON.errors;
                    let errorHtml = '<div class="alert alert-danger"><ul>';
                    $.each(errors, function(key, value) {
                        errorHtml += '<li>' + value[0] + '</li>';
                    });
                    errorHtml += '</ul></div>';
                    $('#invoice-message').html(errorHtml);
                }
            });
        });
    </script>
@endsection
