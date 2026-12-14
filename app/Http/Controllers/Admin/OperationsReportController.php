<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OperationsReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'filter' => 'nullable|in:day,week,month,year',
            'date' => 'nullable|date',
        ]);

        $filter = $validated['filter'] ?? 'month';
        $date = Carbon::parse($validated['date'] ?? now()->toDateString());
        $start = (clone $date)->startOfDay();
        $end = (clone $date)->endOfDay();

        if ($filter === 'week') {
            $start = (clone $date)->startOfWeek();
            $end = (clone $date)->endOfWeek();
        } elseif ($filter === 'month') {
            $start = (clone $date)->startOfMonth();
            $end = (clone $date)->endOfMonth();
        } elseif ($filter === 'year') {
            $start = (clone $date)->startOfYear();
            $end = (clone $date)->endOfYear();
        }

        $sales = DB::table('sales')
            ->join('sale_details', 'sales.id', '=', 'sale_details.sale_id')
            ->join('product_sizes', 'sale_details.product_size_id', '=', 'product_sizes.id')
            ->join('product_types', 'product_sizes.product_type_id', '=', 'product_types.id')
            ->leftJoin('users', 'sales.user_id', '=', 'users.id')
            ->whereBetween('sales.sales_date', [$start->toDateString(), $end->toDateString()]);

        $salesSummary = (clone $sales)->selectRaw(
            'COALESCE(SUM(sale_details.quantity_picked), 0) as picked, COALESCE(SUM(sale_details.quantity_sold), 0) as sold, COALESCE(SUM(sale_details.quantity_picked - sale_details.quantity_sold), 0) as returned, COALESCE(SUM(sale_details.total_amount), 0) as revenue, COUNT(DISTINCT sales.id) as sale_count'
        )->first();

        $salesByProduct = (clone $sales)->select(
            'product_types.name as type_name', 'product_sizes.size as size_name',
            DB::raw('SUM(sale_details.quantity_picked) as picked'),
            DB::raw('SUM(sale_details.quantity_sold) as sold'),
            DB::raw('SUM(sale_details.quantity_picked - sale_details.quantity_sold) as returned'),
            DB::raw('SUM(sale_details.total_amount) as revenue')
        )->groupBy('product_types.name', 'product_sizes.size')
            ->orderBy('product_types.name')->orderBy('product_sizes.size')->get();

        $salesByStaff = (clone $sales)->select(
            'users.name as staff_name',
            DB::raw('COUNT(DISTINCT sales.id) as sale_count'),
            DB::raw('SUM(sale_details.quantity_sold) as sold'),
            DB::raw('SUM(sale_details.total_amount) as revenue')
        )->groupBy('users.name')->orderByDesc('revenue')->get();

        $production = DB::table('productions')
            ->join('product_sizes', 'productions.product_size_id', '=', 'product_sizes.id')
            ->join('product_types', 'product_sizes.product_type_id', '=', 'product_types.id')
            ->whereBetween('productions.production_date', [$start->toDateString(), $end->toDateString()]);

        $productionSummary = (clone $production)->selectRaw(
            'COALESCE(SUM(productions.quantity), 0) as units, COUNT(*) as entries'
        )->first();
        $productionByProduct = (clone $production)->select(
            'product_types.name as type_name', 'product_sizes.size as size_name',
            DB::raw('SUM(productions.quantity) as units'), DB::raw('COUNT(*) as entries')
        )->groupBy('product_types.name', 'product_sizes.size')
            ->orderBy('product_types.name')->orderBy('product_sizes.size')->get();

        $stockMovement = collect();
        foreach ($productionByProduct as $row) {
            $key = $row->type_name . '|' . $row->size_name;
            $stockMovement[$key] = [
                'type_name' => $row->type_name,
                'size_name' => $row->size_name,
                'produced' => (int) $row->units,
                'picked' => 0,
                'sold' => 0,
                'returned' => 0,
                'net_change' => (int) $row->units,
            ];
        }
        foreach ($salesByProduct as $row) {
            $key = $row->type_name . '|' . $row->size_name;
            $movement = $stockMovement->get($key, [
                'type_name' => $row->type_name,
                'size_name' => $row->size_name,
                'produced' => 0,
                'picked' => 0,
                'sold' => 0,
                'returned' => 0,
                'net_change' => 0,
            ]);
            $movement['picked'] = (int) $row->picked;
            $movement['sold'] = (int) $row->sold;
            $movement['returned'] = (int) $row->returned;
            $movement['net_change'] = $movement['produced'] - $movement['sold'];
            $stockMovement->put($key, $movement);
        }

        $orders = DB::table('orders')->whereBetween('created_at', [$start, $end]);
        $orderSummary = (clone $orders)->selectRaw(
            "COUNT(*) as order_count, COALESCE(SUM(total_price), 0) as order_value, COALESCE(SUM(CASE WHEN payment_status = 'paid' THEN total_price ELSE 0 END), 0) as paid_value, COALESCE(SUM(CASE WHEN payment_status = 'paid' THEN 1 ELSE 0 END), 0) as paid_count, COALESCE(SUM(CASE WHEN payment_status = 'pending' THEN 1 ELSE 0 END), 0) as pending_count, COALESCE(SUM(CASE WHEN payment_status = 'failed' THEN 1 ELSE 0 END), 0) as failed_count, COALESCE(SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END), 0) as delivered_count"
        )->first();
        $orderRows = (clone $orders)->leftJoin('customers', 'orders.customer_id', '=', 'customers.id')
            ->select('orders.*', 'customers.name as customer_name', 'customers.phone_number')
            ->orderByDesc('orders.created_at')->get();

        return view('admin.reports.operations', [
            'filter' => $filter,
            'date' => $date->toDateString(),
            'periodLabel' => $start->format('d M Y') . ' to ' . $end->format('d M Y'),
            'salesSummary' => $salesSummary,
            'salesByProduct' => $salesByProduct,
            'salesByStaff' => $salesByStaff,
            'productionSummary' => $productionSummary,
            'productionByProduct' => $productionByProduct,
            'stockMovement' => $stockMovement->sortBy(fn ($row) => $row['type_name'] . '|' . $row['size_name'])->values(),
            'orderSummary' => $orderSummary,
            'orderRows' => $orderRows,
        ]);
    }
}
