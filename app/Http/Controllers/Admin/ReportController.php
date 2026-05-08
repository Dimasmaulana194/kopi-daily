<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate   = $request->get('end_date', now()->toDateString());

        $orders = Order::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('status', '!=', 'cancelled')
            ->latest()
            ->get();

        $totalRevenue = $orders->sum('total_amount');
        $totalOrders  = $orders->count();

        return view('admin.reports.sales', compact('orders', 'totalRevenue', 'totalOrders', 'startDate', 'endDate'));
    }
}
