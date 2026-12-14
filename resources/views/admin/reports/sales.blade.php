@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div><h4 class="mb-1">Counter Sales Report</h4><p class="text-muted mb-0">Sales are grouped by the recorded sales date. Period: {{ $periodLabel }}</p></div>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <select name="filter" class="form-control">
            <option value="day" @selected($filterType === 'day')>Day</option>
            <option value="week" @selected($filterType === 'week')>Week</option>
            <option value="month" @selected($filterType === 'month')>Month</option>
            <option value="year" @selected($filterType === 'year')>Year</option>
        </select>
    </div>
    <div class="col-md-3">
        <input type="date" name="date" value="{{ $date }}" class="form-control">
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary">Filter</button>
    </div>
</form>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Product Type</th>
            <th>Size</th>
            <th>Total Picked</th>
            <th>Total Sold</th>
            <th>Total Amount</th>
        </tr>
    </thead>
    <tbody>
        @forelse($perSize as $row)
            <tr>
                <td>{{ $row->type_name }}</td>
                <td>{{ $row->size_name }}</td>
                <td>{{ $row->total_picked }}</td>
                <td>{{ $row->total_sold }}</td>
                <td>{{ number_format($row->total_amount, 2) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">No results found</td>
            </tr>
        @endforelse
    </tbody>
</table>

<p><strong>Total Metre Box Sold:</strong> {{ $totalMetreQty }} | Amount: {{ number_format($totalMetreAmount,2) }}</p>
<p><strong>Total Adapter Box Sold:</strong> {{ $totalAdapterQty }} | Amount: {{ number_format($totalAdapterAmount,2) }}</p>
@endsection
