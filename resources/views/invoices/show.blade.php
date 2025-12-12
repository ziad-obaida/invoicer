@extends('layouts.app')

@section('title', 'Invoice Details')

@section('content')
    <h2>Invoice #{{ $invoice->invoice_number }}</h2>

    <div class="glass-card p-4 mb-4">
        <p><strong>Client:</strong> {{ $invoice->client->name }}</p>
        <p><strong>Address:</strong> {{ $invoice->client->address }}</p>
        <p><strong>Invoice Date:</strong> {{ $invoice->invoice_date }}</p>
        <p><strong>Due Date:</strong> {{ $invoice->due_date }}</p>
    </div>

    <h5>Items</h5>
    <table class="table table-striped glass-card">
        <thead class="table-dark">
            <tr>
                <th>Description</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->price, 2) }}</td>
                    <td>${{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <a href="{{ route('invoices.pdf', $invoice) }}" class="btn btn-primary mt-3">Download PDF</a>


    <h4 class="mt-3">Total Amount: ${{ number_format($invoice->total_amount, 2) }}</h4>

    <a href="{{ route('invoices.index') }}" class="btn btn-secondary mt-3">Back to Invoices</a>
@endsection
