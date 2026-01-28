<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Initialize stats with default values
        $stats = [
            'total_products' => 0,
            'total_transactions_today' => 0,
            'total_sales_today' => 0,
            'total_transactions_month' => 0,
            'total_sales_month' => 0,
        ];
        
        // Get statistics based on role
        if (in_array($user->role, ['superadmin', 'admin', 'manajer'])) {
            $stats = [
                'total_products' => Product::count(),
                'total_transactions_today' => Transaction::whereDate('created_at', today())->count(),
                'total_sales_today' => Transaction::whereDate('created_at', today())->sum('total') ?? 0,
                'total_transactions_month' => Transaction::whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->count(),
                'total_sales_month' => Transaction::whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->sum('total') ?? 0,
            ];
        }

        // Recent transactions - show only if user has access
        $recentTransactions = collect();
        if (in_array($user->role, ['superadmin', 'admin', 'manajer'])) {
            $recentTransactions = Transaction::with('user')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
        }

        return view('dashboard.index', compact('stats', 'recentTransactions'));
    }
}
