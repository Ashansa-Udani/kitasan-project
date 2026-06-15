<?php

namespace App\Http\Controllers;

use App\Models\Estimate;
use App\Models\Staff;
use App\Models\Setting;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EstimatesExport;
use Barryvdh\DomPDF\Facade\Pdf;

class EstimateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $estimates = Estimate::latest()->get();
        $staff = Staff::all();
        $minProfitRate = Setting::find('min_profit_rate')->value ?? 0.20;
        return view('estimates.index', compact('estimates', 'staff', 'minProfitRate'));
    }

    public function toggleStaff(Request $request)
    {
        $staff = Staff::findOrFail($request->staff_id);
        $staff->available = !$staff->available;
        $staff->save();
        return redirect()->route('estimates.index')->with('success', 'Staff availability updated');
    }

    public function create()
    {
        return view('estimates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'estimate_no' => 'required|unique:estimates',
            'work_name' => 'required',
            'amount_estimate' => 'nullable|numeric',
            'cost_estimate' => 'nullable|numeric',
        ]);
        $validated['gross_profit_estimate'] = ($validated['amount_estimate'] ?? 0) - ($validated['cost_estimate'] ?? 0);
        Estimate::create($validated);
        return redirect()->route('estimates.index')->with('success', '見積を作成しました');
    }

    public function show(Estimate $estimate)
    {
        return view('estimates.show', compact('estimate'));
    }

    public function edit(Estimate $estimate)
    {
        return view('estimates.edit', compact('estimate'));
    }

    public function update(Request $request, Estimate $estimate)
    {
        $validated = $request->validate([
            'work_name' => 'required',
            'amount_estimate' => 'nullable|numeric',
            'cost_estimate' => 'nullable|numeric',
        ]);
        $validated['gross_profit_estimate'] = ($validated['amount_estimate'] ?? 0) - ($validated['cost_estimate'] ?? 0);
        $estimate->update($validated);
        return redirect()->route('estimates.index')->with('success', '見積を更新しました');
    }

    public function destroy(Estimate $estimate)
    {
        $estimate->delete();
        return redirect()->route('estimates.index')->with('success', '見積を削除しました');
    }

    public function exportExcel()
    {
        return Excel::download(new EstimatesExport, 'estimates_'.date('Ymd').'.xlsx');
    }

    public function generateInvoice(Estimate $estimate)
    {
        $company = Setting::find('company_name')->value ?? '株式会社 北三工業';
        $pdf = Pdf::loadView('pdf.invoice', compact('estimate', 'company'));
        return $pdf->download('invoice_'.$estimate->estimate_no.'.pdf');
    }
}