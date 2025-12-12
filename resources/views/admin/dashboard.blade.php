@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <h2 class="mb-4">Admin Dashboard</h2>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="glass-card p-4 text-center">
                <h4>Users</h4>
                <p>{{ $totalUsers }}</p>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary btn-sm">Manage Users</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 text-center">
                <h4>Clients</h4>
                <p>{{ $totalClients }}</p>
                <a href="{{ route('clients.index') }}" class="btn btn-outline-primary btn-sm">View Clients</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 text-center">
                <h4>Invoices</h4>
                <p>{{ $totalInvoices }}</p>
                <a href="{{ route('invoices.index') }}" class="btn btn-outline-primary btn-sm">View Invoices</a>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4 text-center">
                <h4>Total Revenue</h4>
                <p>${{ number_format($totalAmount, 2) }}</p>
            </div>
        </div>
    </div>

    {{-- Chart for invoices per month --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="glass-card p-4">
                <h5>Invoices Total per Month</h5>
                <canvas id="invoiceChart" height="100"></canvas>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('invoiceChart').getContext('2d');
            const invoiceChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json(array_keys($invoicesByMonth ?? [])),
                    datasets: [{
                        label: 'Invoices Total per Month',
                        data: @json(array_values($invoicesByMonth ?? [])),
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        </script>
    @endpush
@endsection
