<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Production;
use Carbon\Carbon;
use DB;

class ProductionReportController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->filter ?? 'day';
        $date   = $request->date ?? now()->toDateString();

        $baseQuery = DB::table('productions')
            ->join('product_sizes', 'productions.product_size_id', '=', 'product_sizes.id')
            ->join('product_types', 'product_sizes.product_type_id', '=', 'product_types.id');

        // Apply date filters using production_date
        if ($filter === 'day') {
            $baseQuery->whereDate('productions.production_date', $date);
        } elseif ($filter === 'week') {
            $baseQuery->whereBetween('productions.production_date', [
                Carbon::parse($date)->startOfWeek(),
                Carbon::parse($date)->endOfWeek(),
            ]);
        } elseif ($filter === 'month') {
            $baseQuery->whereMonth('productions.production_date', Carbon::parse($date)->month)
                      ->whereYear('productions.production_date', Carbon::parse($date)->year);
        } elseif ($filter === 'year') {
            $baseQuery->whereYear('productions.production_date', Carbon::parse($date)->year);
        }

        $perSize = (clone $baseQuery)
            ->select(
                'product_types.name as type_name',
                'product_sizes.size as size_name',
                DB::raw('SUM(productions.quantity) as total_produced')
            )
            ->groupBy('product_types.name', 'product_sizes.size')
            ->get();

        $normalizedProductName = "LOWER(REPLACE(REPLACE(REPLACE(product_types.name, ' ', ''), '_', ''), '-', ''))";

        $totals = (clone $baseQuery)->select(
            DB::raw("SUM(CASE WHEN {$normalizedProductName} = 'metrebox' THEN productions.quantity ELSE 0 END) as metre_total"),
            DB::raw("SUM(CASE WHEN {$normalizedProductName} = 'adapterbox' THEN productions.quantity ELSE 0 END) as adapter_total")
        )->first();

        return view('admin.reports.production', [
            'perSize'      => $perSize,
            'totalMetre'   => $totals->metre_total ?? 0,
            'totalAdapter' => $totals->adapter_total ?? 0,
            'filter'       => $filter,
            'date'         => $date,
        ]);
    }
}
