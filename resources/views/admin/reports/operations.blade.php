@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h2 class="mb-1">Operations report</h2>
            <p class="text-muted mb-0">Production, counter sales, stock movement, customer orders and confirmed M-Pesa payments.</p>
        </div>
        <span class="badge text-bg-dark fs-6">{{ $periodLabel }}</span>
    </div>

    <form method="GET" action="{{ route('admin.reports.operations') }}" class="card card-body mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-sm-4 col-lg-3">
                <label for="filter" class="form-label">Reporting period</label>
                <select id="filter" name="filter" class="form-select">
                    @foreach(['day' => 'Day', 'week' => 'Week', 'month' => 'Month', 'year' => 'Year'] as $value => $label)
                        <option value="{{ $value }}" @selected($filter === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-4 col-lg-3">
                <label for="date" class="form-label">Reference date</label>
                <input id="date" type="date" name="date" value="{{ $date }}" class="form-control">
            </div>
            <div class="col-sm-4 col-lg-2">
                <button class="btn btn-primary w-100" type="submit"><i class="bi bi-funnel me-1"></i> Apply</button>
            </div>
        </div>
        <div class="form-text mt-2">The selected date anchors the day, week, month or year shown above.</div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-muted small">Units produced</div><div class="fs-3 fw-semibold">{{ number_format($productionSummary->units) }}</div><div class="small text-muted">{{ number_format($productionSummary->entries) }} production entries</div></div></div></div>
        <div class="col-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-muted small">Counter sales</div><div class="fs-3 fw-semibold">KES {{ number_format($salesSummary->revenue, 2) }}</div><div class="small text-muted">{{ number_format($salesSummary->sale_count) }} records &middot; {{ number_format($salesSummary->sold) }} units sold</div></div></div></div>
        <div class="col-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-muted small">Online order value</div><div class="fs-3 fw-semibold">KES {{ number_format($orderSummary->order_value, 2) }}</div><div class="small text-muted">{{ number_format($orderSummary->order_count) }} orders &middot; {{ number_format($orderSummary->delivered_count) }} delivered</div></div></div></div>
        <div class="col-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="text-muted small">Online payments confirmed</div><div class="fs-3 fw-semibold text-success">KES {{ number_format($orderSummary->paid_value, 2) }}</div><div class="small text-muted">{{ number_format($orderSummary->paid_count) }} paid &middot; {{ number_format($orderSummary->pending_count) }} pending &middot; {{ number_format($orderSummary->failed_count) }} failed</div></div></div></div>
    </div>

    <div class="card mb-4">
        <div class="card-header fw-semibold">Stock movement for the selected period</div>
        <div class="table-responsive"><table class="table table-striped table-hover mb-0">
            <thead><tr><th>Product</th><th>Size</th><th class="text-end">Produced</th><th class="text-end">Picked</th><th class="text-end">Returned</th><th class="text-end">Sold</th><th class="text-end">Net stock change</th></tr></thead>
            <tbody>
            @forelse($stockMovement as $row)
                <tr><td>{{ $row['type_name'] }}</td><td>{{ $row['size_name'] }}</td><td class="text-end">{{ number_format($row['produced']) }}</td><td class="text-end">{{ number_format($row['picked']) }}</td><td class="text-end">{{ number_format($row['returned']) }}</td><td class="text-end">{{ number_format($row['sold']) }}</td><td class="text-end fw-semibold">{{ $row['net_change'] > 0 ? '+' : '' }}{{ number_format($row['net_change']) }}</td></tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No production or counter sales movements were recorded for this period.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <div class="card-footer small text-muted">Net stock change is production minus units sold for this period; it is not the opening or closing warehouse balance.</div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-7">
            <div class="card h-100">
                <div class="card-header fw-semibold">Counter sales by product and size</div>
                <div class="table-responsive"><table class="table table-striped table-hover mb-0">
                    <thead><tr><th>Product</th><th>Size</th><th class="text-end">Picked</th><th class="text-end">Sold</th><th class="text-end">Returned</th><th class="text-end">Sales value</th></tr></thead>
                    <tbody>
                    @forelse($salesByProduct as $row)
                        <tr><td>{{ $row->type_name }}</td><td>{{ $row->size_name }}</td><td class="text-end">{{ number_format($row->picked) }}</td><td class="text-end">{{ number_format($row->sold) }}</td><td class="text-end">{{ number_format($row->returned) }}</td><td class="text-end">KES {{ number_format($row->revenue, 2) }}</td></tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No counter sales were recorded for this period.</td></tr>
                    @endforelse
                    </tbody>
                </table></div>
                <div class="card-footer small text-muted">{{ number_format($salesSummary->picked) }} picked &minus; {{ number_format($salesSummary->sold) }} sold = {{ number_format($salesSummary->returned) }} returned.</div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card h-100">
                <div class="card-header fw-semibold">Production by product and size</div>
                <div class="table-responsive"><table class="table table-striped table-hover mb-0">
                    <thead><tr><th>Product</th><th>Size</th><th class="text-end">Units produced</th><th class="text-end">Entries</th></tr></thead>
                    <tbody>
                    @forelse($productionByProduct as $row)
                        <tr><td>{{ $row->type_name }}</td><td>{{ $row->size_name }}</td><td class="text-end">{{ number_format($row->units) }}</td><td class="text-end">{{ number_format($row->entries) }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No production was recorded for this period.</td></tr>
                    @endforelse
                    </tbody>
                </table></div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header fw-semibold">Sales by staff member</div>
                <div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Staff</th><th class="text-end">Sales records</th><th class="text-end">Units sold</th><th class="text-end">Sales value</th></tr></thead><tbody>
                    @forelse($salesByStaff as $row)
                        <tr><td>{{ $row->staff_name ?: 'Unassigned' }}</td><td class="text-end">{{ number_format($row->sale_count) }}</td><td class="text-end">{{ number_format($row->sold) }}</td><td class="text-end">KES {{ number_format($row->revenue, 2) }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No staff sales recorded for this period.</td></tr>
                    @endforelse
                </tbody></table></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100"><div class="card-header fw-semibold">Online order status</div><div class="card-body">
                <div class="d-flex justify-content-between border-bottom py-2"><span>Orders placed</span><strong>{{ number_format($orderSummary->order_count) }}</strong></div>
                <div class="d-flex justify-content-between border-bottom py-2"><span>Delivered</span><strong>{{ number_format($orderSummary->delivered_count) }}</strong></div>
                <div class="d-flex justify-content-between border-bottom py-2"><span>Paid orders</span><strong>{{ number_format($orderSummary->paid_count) }} &middot; KES {{ number_format($orderSummary->paid_value, 2) }}</strong></div>
                <div class="d-flex justify-content-between border-bottom py-2"><span>Payment pending / failed</span><strong>{{ number_format($orderSummary->pending_count) }} / {{ number_format($orderSummary->failed_count) }}</strong></div>
                <p class="small text-muted mt-3 mb-0">Counter sales value and online paid value are shown separately because they come from different payment workflows. Online order value includes unpaid orders.</p>
            </div></div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header fw-semibold">Online order details</div>
        <div class="table-responsive"><table class="table table-striped table-hover mb-0 align-middle">
            <thead><tr><th>Placed</th><th>Customer</th><th>Items</th><th>Fulfilment</th><th>Payment</th><th class="text-end">Order value</th><th>M-Pesa receipt</th></tr></thead>
            <tbody>
            @forelse($orderRows as $order)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, H:i') }}</td>
                    <td>{{ $order->customer_name ?: 'Customer record unavailable' }}<div class="small text-muted">{{ $order->phone_number ?: '—' }}</div></td>
                    <td><ul class="mb-0 ps-3">@foreach((json_decode($order->products, true) ?: []) as $item)<li>{{ $item['name'] ?? 'Item' }} &times; {{ $item['quantity'] ?? 0 }}</li>@endforeach</ul></td>
                    <td><span class="badge text-bg-{{ $order->status === 'delivered' ? 'success' : 'secondary' }}">{{ ucfirst($order->status) }}</span></td>
                    <td><span class="badge text-bg-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'failed' ? 'danger' : 'warning') }}">{{ ucfirst($order->payment_status ?? 'unpaid') }}</span>@if($order->result_description)<div class="small text-muted mt-1">{{ $order->result_description }}</div>@endif</td>
                    <td class="text-end text-nowrap">KES {{ number_format($order->total_price, 2) }}</td>
                    <td>{{ $order->mpesa_receipt_number ?: '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No online orders were placed for this period.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </div>
</div>
@endsection
