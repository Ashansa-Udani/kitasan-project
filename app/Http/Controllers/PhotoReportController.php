<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PhotoReport;
use App\Models\Photo;
use App\Models\Setting;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PhotoReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $reports = PhotoReport::with('order')->latest()->get();
        return view('photo_reports.index', compact('reports'));
    }

    public function create()
    {
        $orders = Order::doesntHave('photoReport')->get();
        return view('photo_reports.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'description' => 'nullable|string',
            'photos.*' => 'image|max:5120',
            'captions.*' => 'nullable|string',
        ]);

        $photoReport = PhotoReport::create([
            'order_id' => $request->order_id,
            'report_no' => 'PR-'.date('YmdHis'),
            'description' => $request->description,
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store('photos', 'public');
                Photo::create([
                    'photo_report_id' => $photoReport->id,
                    'filename' => $path,
                    'caption' => $request->captions[$index] ?? '',
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()->route('photo_reports.index')->with('success', '写真報告書を作成しました');
    }

    public function show(PhotoReport $photoReport)
    {
        return view('photo_reports.show', compact('photoReport'));
    }

    public function edit(PhotoReport $photoReport)
    {
        return view('photo_reports.edit', compact('photoReport'));
    }

    public function update(Request $request, PhotoReport $photoReport)
    {
        $photoReport->update($request->only('description'));
        return redirect()->route('photo_reports.index')->with('success', '更新しました');
    }

    public function destroy(PhotoReport $photoReport)
    {
        foreach ($photoReport->photos as $photo) {
            Storage::disk('public')->delete($photo->filename);
        }
        $photoReport->delete();
        return redirect()->route('photo_reports.index')->with('success', '削除しました');
    }

    public function deletePhoto(Photo $photo)
    {
        Storage::disk('public')->delete($photo->filename);
        $photo->delete();
        return back()->with('success', '写真を削除しました');
    }

    public function generatePdf(PhotoReport $photoReport)
    {
        $order = $photoReport->order;
        $photos = $photoReport->photos;
        $company = Setting::find('company_name')->value ?? '株式会社 北三工業';
        $pdf = Pdf::loadView('pdf.photo_report', compact('photoReport', 'order', 'photos', 'company'));
        return $pdf->download('photo_report_'.$photoReport->report_no.'.pdf');
    }
}