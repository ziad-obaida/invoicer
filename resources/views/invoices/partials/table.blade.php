<table class="table table-striped table-hover glass-card">
    <thead class="table-dark">
        <tr>
            <th>Invoice #</th>
            <th>Client</th>
            <th>Date</th>
            <th>Due Date</th>
            <th>Total</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($invoices as $invoice)
            <tr>
                <td>{{ $invoice->invoice_number }}</td>
                <td>{{ $invoice->client->name }}</td>
                <td>{{ $invoice->invoice_date }}</td>
                <td>{{ $invoice->due_date }}</td>
                <td>${{ number_format($invoice->total_amount, 2) }}</td>
                <td>
                    <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-info">View</a>

                    @if (auth()->user()->role === 'admin' || auth()->id() === $invoice->user_id)
                        <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-sm btn-primary">Edit</a>

                        <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Delete this invoice?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">No invoices found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $invoices->links() }}
</div>
