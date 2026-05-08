<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Menu;
use App\Models\Reservation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMenus        = Menu::count();
        $totalOrders       = Order::count();
        $totalReservations = Reservation::count();
        $totalRevenue      = Order::where('status', '!=', 'cancelled')->sum('total_amount');
        $recentOrders      = Order::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalMenus',
            'totalOrders',
            'totalReservations',
            'totalRevenue',
            'recentOrders'
        ));
    }
}
