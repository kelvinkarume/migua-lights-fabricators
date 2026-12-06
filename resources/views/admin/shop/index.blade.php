@extends('layouts.app')

@section('content')
<style>
    .shop-page { color: #17231d; }
    .shop-hero { background: linear-gradient(115deg, #173f5f, #286b87 60%, #79b8bf); border-radius: 18px; color: #fff; overflow: hidden; padding: 1.75rem 2rem; position: relative; }
    .shop-hero:after { border: 1px solid rgba(255,255,255,.2); border-radius: 50%; content: ''; height: 250px; position: absolute; right: -90px; top: -110px; width: 250px; }
    .shop-eyebrow { color: #c1eddf; font-size: .72rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
    .shop-hero h1 { font-weight: 800; letter-spacing: -.04em; position: relative; z-index: 1; }
    .shop-hero p { color: rgba(255,255,255,.8); position: relative; z-index: 1; }
    .shop-kpi { background: #fff; border: 1px solid #dce8e0; border-radius: 14px; box-shadow: 0 8px 22px rgba(21,55,36,.06); height: 100%; padding: 1.15rem; }
    .shop-kpi-icon { align-items: center; background: #e1f2ed; border-radius: 10px; color: #177245; display: inline-flex; height: 38px; justify-content: center; width: 38px; }
    .shop-kpi-label { color: #6b7a70; font-size: .78rem; }
    .shop-kpi-value { color: #173f5f; font-size: 1.55rem; font-weight: 800; }
    .shop-panel { background: #fff; border: 1px solid #dce8e0; border-radius: 15px; box-shadow: 0 8px 22px rgba(21,55,36,.05); }
    .shop-panel-header { border-bottom: 1px solid #e7eee9; padding: 1rem 1.25rem; }
    .shop-panel-body { padding: 1.25rem; }
    .shop-table th { color: #6b7a70; font-size: .72rem; letter-spacing: .06em; text-transform: uppercase; }
    .shop-table td { vertical-align: middle; }
    .shop-status { border-radius: 999px; font-size: .72rem; font-weight: 700; padding: .35rem .6rem; }
    .shop-status-paid { background: #e1f2ed; color: #177245; }
    .shop-status-pending { background: #fff3cd; color: #856404; }
    .shop-status-failed { background: #f8d7da; color: #842029; }
    .shop-status-unpaid { background: #e9ecef; color: #495057; }
    .shop-bar { background: #e5eef1; border-radius: 999px; height: 8px; overflow: hidden; }
    .shop-bar span { background: #2d8b76; border-radius: inherit; display: block; height: 100%; }
    .shop-empty { color: #77857d; padding: 2rem 0; text-align: center; }
</style>

<div class="shop-page">
    <section class="shop-hero mb-4">
        <div class="shop-eyebrow mb-2">Migua commerce centre</div>
        <h1 class="h2 mb-2">My Shop</h1>
        <p class="mb-0">See every customer order, follow payment performance, and understand what is moving through the shop.</p>
    </section>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3"><div class="shop-kpi"><span class="shop-kpi-icon mb-3"><i class="bi bi-bag-check"></i></span><div class="shop-kpi-label">Orders in view</div><div class="shop-kpi-value">{{ number_format($totalOrders) }}</div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="shop-kpi"><span class="shop-kpi-icon mb-3"><i class="bi bi-check2-circle"></i></span><div class="shop-kpi-label">Successful payments</div><div class="shop-kpi-value">{{ number_format($paidOrders) }}</div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="shop-kpi"><span class="shop-kpi-icon mb-3"><i class="bi bi-cash-stack"></i></span><div class="shop-kpi-label">Paid revenue</div><div class="shop-kpi-value">KES {{ number_format($paidRevenue, 2) }}</div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="shop-kpi"><span class="shop-kpi-icon mb-3"><i class="bi bi-people"></i></span><div class="shop-kpi-label">Customers in view</div><div class="shop-kpi-value">{{ number_format($customerCount) }}</div></div></div>
    </div>

    <div class="shop-panel mb-4">
        <div class="shop-panel-body">
            <form method="GET" action="{{ route('admin.shop.index') }}" class="row g-2 align-items-end">
                <div class="col-lg-4"><label class="form-label small fw-semibold" for="search">Search orders</label><input id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Customer, phone, or order #"></div>
                <div class="col-md-4 col-lg-2"><label class="form-label small fw-semibold" for="payment_status">Payment</label><select id="payment_status" name="payment_status" class="form-select"><option value="">All payments</option><option value="paid" @selected(request('payment_status') === 'paid')>Paid</option><option value="pending" @selected(request('payment_status') === 'pending')>Awaiting</option><option value="failed" @selected(request('payment_status') === 'failed')>Failed</option><option value="unpaid" @selected(request('payment_status') === 'unpaid')>Unpaid</option></select></div>
                <div class="col-md-4 col-lg-2"><label class="form-label small fw-semibold" for="order_status">Order</label><select id="order_status" name="order_status" class="form-select"><option value="">All orders</option><option value="pending" @selected(request('order_status') === 'pending')>Pending</option><option value="delivered" @selected(request('order_status') === 'delivered')>Delivered</option></select></div>
                <div class="col-md-4 col-lg-2"><label class="form-label small fw-semibold" for="date">Date</label><input type="date" id="date" name="date" value="{{ request('date') }}" class="form-control"></div>
                <div class="col-lg-2 d-flex gap-2"><button class="btn btn-primary flex-grow-1"><i class="bi bi-funnel me-1"></i> Filter</button><a href="{{ route('admin.shop.index') }}" class="btn btn-light border" title="Reset filters"><i class="bi bi-arrow-counterclockwise"></i></a></div>
            </form>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-8"><div class="shop-panel h-100"><div class="shop-panel-header d-flex justify-content-between align-items-center"><h2 class="h5 mb-0">Order activity</h2><span class="small text-muted">{{ $orders->total() }} matching orders</span></div><div class="table-responsive"><table class="table shop-table mb-0"><thead><tr><th class="ps-3">Order</th><th>Customer</th><th>Amount</th><th>Payment</th><th>Order status</th><th>Action</th><th class="pe-3">Date</th></tr></thead><tbody>@forelse($orders as $order)<tr><td class="ps-3 fw-semibold">#{{ $order->id }}</td><td>{{ $order->customer?->name ?? 'Guest customer' }}<small class="d-block text-muted">{{ $order->customer?->phone_number ?? 'No phone' }}</small></td><td class="fw-semibold">KES {{ number_format($order->total_price, 2) }}</td><td>@php($paymentStatus = $order->payment_status ?: 'unpaid')<span class="shop-status shop-status-{{ $paymentStatus }}">{{ ucfirst($paymentStatus) }}</span>@if($order->mpesa_receipt_number)<small class="d-block text-muted">{{ $order->mpesa_receipt_number }}</small>@endif</td><td>{{ ucfirst($order->status) }}</td><td>@if($order->status === 'pending' && $paymentStatus === 'paid')<form method="POST" action="{{ route('admin.orders.approve', $order->id) }}">@csrf<button class="btn btn-sm btn-outline-success" title="Mark order delivered"><i class="bi bi-check2"></i></button></form>@else<span class="text-muted">-</span>@endif</td><td class="pe-3 text-muted">{{ $order->created_at?->format('d M Y') }}</td></tr>@empty<tr><td colspan="7"><div class="shop-empty"><i class="bi bi-inbox fs-3 d-block mb-2"></i>No orders match these filters.</div></td></tr>@endforelse</tbody></table></div><div class="p-3">{{ $orders->links() }}</div></div></div>
        <div class="col-xl-4"><div class="shop-panel h-100"><div class="shop-panel-header"><h2 class="h5 mb-0">Payment pulse</h2></div><div class="shop-panel-body"><div class="d-flex justify-content-between mb-2"><span class="text-muted">Awaiting payment</span><strong>{{ $awaitingPayment }}</strong></div><div class="d-flex justify-content-between mb-3"><span class="text-muted">Failed payments</span><strong class="text-danger">{{ $failedPayments }}</strong></div><hr><h3 class="small fw-bold text-uppercase text-muted">Paid revenue, last 6 months</h3>@php($maxRevenue = max(1, $revenueTrend->max('amount')))<div class="d-flex align-items-end gap-2" style="height: 130px;">@foreach($revenueTrend as $month)<div class="align-items-center d-flex flex-column flex-grow-1 h-100 justify-content-end"><div class="bg-success-subtle rounded-top w-100" style="height: {{ max(6, ($month['amount'] / $maxRevenue) * 100) }}%;" title="KES {{ number_format($month['amount'], 2) }}"></div><small class="mt-2 text-muted">{{ $month['label'] }}</small></div>@endforeach</div></div></div></div>
    </div>

    <div class="shop-panel"><div class="shop-panel-header"><h2 class="h5 mb-0">Top products by paid quantity</h2></div><div class="shop-panel-body">@if($productDemand->isEmpty())<div class="shop-empty">No paid product data yet.</div>@else @php($maxDemand = max(1, $productDemand->max())) @foreach($productDemand as $product => $quantity)<div class="mb-3"><div class="d-flex justify-content-between mb-1"><span class="fw-semibold">{{ $product }}</span><span class="text-muted">{{ number_format($quantity) }} sold</span></div><div class="shop-bar"><span style="width: {{ ($quantity / $maxDemand) * 100 }}%;"></span></div></div>@endforeach @endif</div></div>
</div>
@endsection