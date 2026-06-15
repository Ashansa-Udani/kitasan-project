<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Estimate;
use App\Models\Setting;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OrdersExport;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $orders = Order::latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $estimates = Estimate::where('status', '!=', 'ordered')->get();
        return view('orders.create', compact('estimates'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'contract_no'     => 'required|unique:orders',
            'project_name'    => 'required',
            'contract_amount' => 'required|numeric',
            'work_type'       => 'required',
        ]);
        Order::create($validated);
        return redirect()->route('orders.index')->with('success', '受注を作成しました');
    }

    public function show(Order $order)
    {
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $estimates = Estimate::all();
        return view('orders.edit', compact('order', 'estimates'));
    }

    public function update(Request $request, Order $order)
    {
        $order->update($request->all());
        return redirect()->route('orders.index')->with('success', '受注を更新しました');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', '受注を削除しました');
    }

    // ★ 受注一覧を Excel でダウンロード
    public function exportExcel()
    {
        return Excel::download(new OrdersExport, 'orders_'.date('Ymd').'.xlsx');
    }

    // ★ 受注一覧を PDF でダウンロード
    public function exportPdf()
    {
        $orders  = Order::latest()->get();
        $company = Setting::find('company_name')->value ?? '株式会社 北三工業';
        $pdf = Pdf::loadView('pdf.orders_list', compact('orders', 'company'))
                  ->setPaper('a4', 'landscape');
        return $pdf->download('orders_'.date('Ymd').'.pdf');
    }
}
