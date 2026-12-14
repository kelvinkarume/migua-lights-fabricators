@extends('layouts.public')

@section('title', 'My Orders')
@section('robots', 'noindex,nofollow')

@section('content')

<div class="container my-5">
    <h2 class="fw-bold mb-4"><i class="bi bi-receipt me-2"></i>My Orders</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($orders->isEmpty())
        <div class="alert alert-info">You have no orders yet.</div>
    @else
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Products</th>
                    <th>Total (KES)</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @php
                            $orderProducts = $order->products;
                            if (is_string($orderProducts)) {
                                $orderProducts = json_decode($orderProducts, true) ?: [];
                            }
                        @endphp
                        <ul class="list-unstyled mb-0">
                            @foreach($orderProducts ?? [] as $item)
                                <li>{{ $item['name'] }} x {{ $item['quantity'] }} = KES {{ number_format($item['subtotal']) }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="fw-bold">KES {{ number_format($order->total_price) }}</td>
                    <td>
                        @if($order->status == 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @else
                            <span class="badge bg-success">Delivered</span>
                        @endif
                        <br>
                        @if($order->payment_status === 'paid')
                            <span class="badge bg-success mt-1">Paid</span>
                        @elseif($order->payment_status === 'pending')
                            <span class="badge bg-info text-dark mt-1">Awaiting payment</span>
                        @elseif($order->payment_status === 'failed')
                            <span class="badge bg-danger mt-1">Payment failed</span>
                        @else
                            <span class="badge bg-secondary mt-1">Unpaid</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" @disabled($order->status !== 'pending' || $order->payment_status !== 'unpaid')>Delete</button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('orders.create') }}" class="btn btn-success mt-3">Place New Order</a>
</div>

@endsection
