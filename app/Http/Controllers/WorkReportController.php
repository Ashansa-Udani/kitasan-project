<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\WorkReport;
use App\Models\Setting;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\WorkReportsExport;

class WorkReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $reports = WorkReport::with('order')->latest()->get();
        return view('work_reports.index', compact('reports'));
    }

    public function create()
    {
        $orders = Order::doesntHave('workReport')->get();
        return view('work_reports.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id'         => 'required|exists:orders,id',
            'report_date'      => 'required|date',
            'work_date_start'  => 'required|date',
            'work_date_end'    => 'required|date',
            'worker_name'      => 'required',
            'work_description' => 'required',
        ]);
        $validated['report_no'] = 'WR-'.date('YmdHis');
        WorkReport::create($validated);
        return redirect()->route('work_reports.index')->with('success', '作業報告書を作成しました');
    }

    public function show(WorkReport $workReport)
    {
        return view('work_reports.show', compact('workReport'));
    }

    public function edit(WorkReport $workReport)
    {
        return view('work_reports.edit', compact('workReport'));
    }

    public function update(Request $request, WorkReport $workReport)
    {
        $workReport->update($request->all());
        return redirect()->route('work_reports.index')->with('success', '更新しました');
    }

    public function destroy(WorkReport $workReport)
    {
        $workReport->delete();
        return redirect()->route('work_reports.index')->with('success', '削除しました');
    }

    // 単件 PDF（既存）
    public function generatePdf(WorkReport $workReport)
    {
        $order   = $workReport->order;
        $company = Setting::find('company_name')->value ?? '株式会社 北三工業';
        $pdf     = Pdf::loadView('pdf.work_report', compact('workReport', 'order', 'company'));
        return $pdf->download('work_report_'.$workReport->report_no.'.pdf');
    }

    // ★ 作業報告書一覧を Excel でダウンロード
    public function exportExcel()
    {
        return Excel::download(new WorkReportsExport, 'work_reports_'.date('Ymd').'.xlsx');
    }
}
