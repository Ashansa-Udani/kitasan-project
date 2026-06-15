<?php

namespace App\Http\Controllers;

use App\Models\Estimate;
use App\Models\Order;
use App\Models\WorkReport;
use App\Models\PhotoReport;
use App\Models\Staff;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $stats = [
            'estimates'     => Estimate::count(),
            'orders'        => Order::count(),
            'work_reports'  => WorkReport::count(),
            'photo_reports' => PhotoReport::count(),
        ];

        $staff           = Staff::all();
        $recentEstimates = Estimate::latest()->take(5)->get();
        $recentOrders    = Order::latest()->take(5)->get();

        return view('dashboard', compact(
            'stats', 'staff', 'recentEstimates', 'recentOrders'
        ));
    }
}