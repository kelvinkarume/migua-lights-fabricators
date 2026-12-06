<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $ordersQuery = Order::with('customer')->latest();

        if ($request->filled('payment_status')) {
            $ordersQuery->where('payment_status', $request->payment_status);
        }

        if ($request->filled('order_status')) {
            $ordersQuery->where('status', $request->order_status);
        }

        if ($request->filled('date')) {
            $ordersQuery->whereDate('created_at', $request->date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $ordersQuery->where(function ($query) use ($search) {
                $query->whereHas('customer', function ($customerQuery) use ($search) {
                    $customerQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%");
                })->orWhere('id', $search);
            });
        }

        $analyticsOrders = (clone $ordersQuery)->get();
        $orders = $ordersQuery->paginate(12)->withQueryString();

        $paidOrders = $analyticsOrders->where('payment_status', 'paid');
        $productDemand = collect();

        foreach ($paidOrders as $order) {
            $products = $order->products;

            if (is_string($products)) {
                $products = json_decode($products, true) ?: [];
            }

            foreach ($products as $product) {
                $name = $product['name'] ?? 'Unknown product';
                $quantity = (int) ($product['quantity'] ?? 0);
                $productDemand[$name] = ($productDemand[$name] ?? 0) + $quantity;
            }
        }

        $monthLabels = collect(range(5, 0))->map(function ($monthsAgo) {
            return now()->subMonths($monthsAgo)->startOfMonth();
        });

        $revenueTrend = $monthLabels->map(function (Carbon $month) use ($paidOrders) {
            return [
                'label' => $month->format('M'),
                'amount' => $paidOrders
                    ->filter(fn ($order) => $order->created_at && $order->created_at->isSameMonth($month))
                    ->sum(fn ($order) => (float) $order->total_price),
            ];
        });

        return view('admin.shop.index', [
            'orders' => $orders,
            'totalOrders' => $analyticsOrders->count(),
            'paidOrders' => $paidOrders->count(),
            'paidRevenue' => $paidOrders->sum(fn ($order) => (float) $order->total_price),
            'awaitingPayment' => $analyticsOrders->where('payment_status', 'pending')->count(),
            'failedPayments' => $analyticsOrders->where('payment_status', 'failed')->count(),
            'customerCount' => Customer::whereIn('id', $analyticsOrders->pluck('customer_id')->filter()->unique())->count(),
            'productDemand' => $productDemand->sortDesc()->take(6),
            'revenueTrend' => $revenueTrend,
        ]);
    }
}