<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DB;

class SalesReportController extends Controller
{
    public function salesReport(Request $request)
    {
        $validated = $request->validate([
            'filter' => 'nullable|in:day,week,month,year',
            'date' => 'nullable|date',
        ]);
        $filterType = $validated['filter'] ?? 'day';
        $date = Carbon::parse($validated['date'] ?? now()->toDateString());
        $start = (clone $date)->startOfDay();
        $end = (clone $date)->endOfDay();

        if ($filterType === 'week') {
            $start = (clone $date)->startOfWeek();
            $end = (clone $date)->endOfWeek();
        } elseif ($filterType === 'month') {
            $start = (clone $date)->startOfMonth();
            $end = (clone $date)->endOfMonth();
        } elseif ($filterType === 'year') {
            $start = (clone $date)->startOfYear();
            $end = (clone $date)->endOfYear();
        }

        $query = DB::table('sales')
              ->join('sale_details', 'sales.id', '=', 'sale_details.sale_id')
              ->join('product_sizes', 'sale_details.product_size_id', '=', 'product_sizes.id')
              ->join('product_types', 'product_sizes.product_type_id', '=', 'product_types.id');
        $query->whereBetween('sales.sales_date', [$start->toDateString(), $end->toDateString()]);

        // totals per size
        $perSize = (clone $query)->select(
            'product_types.name as type_name',
            'product_sizes.size as size_name',
            DB::raw('SUM(sale_details.quantity_picked) as total_picked'),
            DB::raw('SUM(sale_details.quantity_sold) as total_sold'),
            DB::raw('SUM(sale_details.total_amount) as total_amount')
        )
        ->groupBy('product_types.name', 'product_sizes.size')
        ->get();

        $normalizedProductName = "LOWER(REPLACE(REPLACE(REPLACE(product_types.name, ' ', ''), '_', ''), '-', ''))";

        $totals = (clone $query)->select(
            DB::raw("SUM(CASE WHEN {$normalizedProductName} = 'metrebox' THEN sale_details.quantity_sold ELSE 0 END) as metre_total_qty"),
            DB::raw("SUM(CASE WHEN {$normalizedProductName} = 'adapterbox' THEN sale_details.quantity_sold ELSE 0 END) as adapter_total_qty"),
            DB::raw("SUM(CASE WHEN {$normalizedProductName} = 'metrebox' THEN sale_details.total_amount ELSE 0 END) as metre_total_amount"),
            DB::raw("SUM(CASE WHEN {$normalizedProductName} = 'adapterbox' THEN sale_details.total_amount ELSE 0 END) as adapter_total_amount")
        )->first();

        return view('admin.reports.sales', [
            'perSize' => $perSize,
            'filterType' => $filterType,
            'date' => $date->toDateString(),
            'periodLabel' => $start->format('d M Y') . ' to ' . $end->format('d M Y'),
            'totalMetreQty' => $totals->metre_total_qty ?? 0,
            'totalAdapterQty' => $totals->adapter_total_qty ?? 0,
            'totalMetreAmount' => $totals->metre_total_amount ?? 0,
            'totalAdapterAmount' => $totals->adapter_total_amount ?? 0,
        ]);
    }
}
