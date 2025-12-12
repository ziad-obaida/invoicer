@extends('layouts.app')

@section('title', 'Invoices')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2>Invoices</h2>
        <a href="{{ route('invoices.create') }}" style="height: 38px;" class="btn btn-success">Add Invoice</a>
    </div>

    <div class="mb-3">
        <div class="input-group">
            <input type="text" id="live-search" class="form-control" placeholder="Search by client or invoice number"
                autocomplete="off">
        </div>
    </div>

    <div id="invoice-results">
        @include('invoices.partials.table', ['invoices' => $invoices])
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            let typingTimer;
            const typingDelay = 300; // ms debounce

            function fetchResults(search) {
                $.ajax({
                    url: "{{ route('invoices.index') }}",
                    type: "GET",
                    data: {
                        search: search
                    },
                    success: function(data) {
                        $('#invoice-results').html(data);
                    },
                    error: function(xhr, status, error) {
                        console.error('Live search error:', status, error);
                    }
                });
            }

            $('#live-search').on('keyup', function() {
                clearTimeout(typingTimer);
                const val = $(this).val();
                typingTimer = setTimeout(function() {
                    fetchResults(val);
                }, typingDelay);
            });

            // handle pagination clicks inside the results (ajaxify pagination)
            $(document).on('click', '#invoice-results .pagination a', function(e) {
                e.preventDefault();
                const url = $(this).attr('href');
                $.get(url, function(data) {
                    $('#invoice-results').html(data);
                });
            });
        });
    </script>
@endsection
