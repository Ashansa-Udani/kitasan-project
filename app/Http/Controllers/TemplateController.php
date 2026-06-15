<?php

namespace App\Http\Controllers;

use App\Services\TemplateExportService;

class TemplateController extends Controller
{
    private TemplateExportService $svc;

    public function __construct()
    {
        $this->middleware('auth');
        $this->svc = new TemplateExportService();
    }

    // ── DB data filled ───────────────────────────────────────────────────────

    public function downloadEstimatesFilled()
    {
        $path = $this->svc->fillEstimatesTemplate();
        return response()->download($path, '令和7年度見積一覧表(KiTASAN)_' . date('Ymd') . '.xlsx');
    }

    public function downloadOrdersFilled()
    {
        $path = $this->svc->fillOrdersTemplate();
        return response()->download($path, 'R7年度_受注一覧表(KiTASAN)_' . date('Ymd') . '.xlsx');
    }

    // Invoice uses VLOOKUP from other files — download blank template
    public function downloadInvoiceTemplate()
    {
        $path = storage_path('app/templates/invoice_template.xlsx');
        return response()->download($path, 'R7年度_請求書(№M070101-070200).xlsx');
    }

    // ── ZIP downloads ────────────────────────────────────────────────────────

    public function downloadExcelZip()
    {
        $path = $this->svc->zipExcel();
        return response()->download($path, 'Excel_Reports_' . date('Ymd') . '.zip');
    }

    public function downloadPdfZip()
    {
        $path = $this->svc->zipPdf();
        return response()->download($path, 'PDF_Reports_' . date('Ymd') . '.zip');
    }

    // ── Blank individual PDFs ────────────────────────────────────────────────

    public function downloadWorkReportPdf()
    {
        return response()->download(storage_path('app/templates/work_report_template.pdf'), '作業報告書.pdf');
    }

    public function downloadPhotoReportPdf()
    {
        return response()->download(storage_path('app/templates/photo_report.pdf'), '写真報告書.pdf');
    }

    public function downloadPhotoReportCover()
    {
        return response()->download(storage_path('app/templates/photo_report_cover.pdf'), '報告書表紙.pdf');
    }
}
