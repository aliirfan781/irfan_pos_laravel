<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $weekStart = Carbon::now()->startOfWeek();
        $monthStart = Carbon::now()->startOfMonth();
        $yearStart = Carbon::now()->startOfYear();

        $dailySales = Sale::whereDate('created_at', $today)->sum('total_amount');
        $weeklySales = Sale::whereBetween('created_at', [
            $weekStart,
            Carbon::now(),
        ])->sum('total_amount');
        $monthlySales = Sale::whereBetween('created_at', [
            $monthStart,
            Carbon::now(),
        ])->sum('total_amount');
        $yearlySales = Sale::whereBetween('created_at', [
            $yearStart,
            Carbon::now(),
        ])->sum('total_amount');

        // REAL inventory value (remaining stock only)
        $inventoryValue = DB::table('stock_entries')
            ->selectRaw('SUM(remaining_quantity * cost_price) as total')
            ->value('total');

        // Counts
        $totalProducts = Product::count();
        $totalCustomers = Customer::count();
        $dueSales = Sale::where('due_amount', '>', 0)->count();

        return view('dashboard.index', compact(
            'dailySales',
            'weeklySales',
            'monthlySales',
            'yearlySales',
            'totalProducts',
            'totalCustomers',
            'dueSales',
            'inventoryValue'
        ));
    }
}
