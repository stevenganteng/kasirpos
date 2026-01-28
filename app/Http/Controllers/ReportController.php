<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        // Get transactions for the selected month/year
        $transactions = Transaction::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->with('items.product')
            ->get();

        // Calculate statistics
        $totalTransaksi = $transactions->count();
        $totalPenjualan = $transactions->sum('total');
        
        // Calculate total modal (harga_beli * qty)
        $totalModal = TransactionItem::whereHas('transaction', function($query) use ($month, $year) {
            $query->whereMonth('created_at', $month)
                  ->whereYear('created_at', $year);
        })->selectRaw('SUM(harga_beli * qty) as total')
          ->value('total') ?? 0;

        $keuntungan = $totalPenjualan - $totalModal;

        // Monthly sales data for chart (last 12 months)
        $monthlySales = Transaction::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(total) as total')
            )
            ->whereYear('created_at', $year)
            ->groupBy('month', 'year')
            ->orderBy('month')
            ->get();

        // Prepare chart data
        $chartLabels = [];
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartLabels[] = date('M', mktime(0, 0, 0, $i, 1));
            $monthData = $monthlySales->firstWhere('month', $i);
            $chartData[] = $monthData ? (float) $monthData->total : 0;
        }

        // Pie chart data (Modal vs Penjualan)
        $pieChartData = [
            ['name' => 'Modal', 'value' => (float) $totalModal],
            ['name' => 'Keuntungan', 'value' => (float) $keuntungan],
        ];

        return view('report.index', compact(
            'month',
            'year',
            'totalTransaksi',
            'totalPenjualan',
            'totalModal',
            'keuntungan',
            'chartLabels',
            'chartData',
            'pieChartData',
            'transactions'
        ));
    }
}
