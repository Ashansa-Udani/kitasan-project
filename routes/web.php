<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EstimateController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\WorkReportController;
use App\Http\Controllers\PhotoReportController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;

Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang');

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {

    // ── Estimates ────────────────────────────────────────────────
    Route::resource('estimates', EstimateController::class);
    Route::post('/estimates/toggle-staff', [EstimateController::class, 'toggleStaff'])->name('estimates.toggleStaff');
    Route::get('/estimates/export/excel', [EstimateController::class, 'exportExcel'])->name('estimates.export');
    Route::get('/estimates/{estimate}/invoice', [EstimateController::class, 'generateInvoice'])->name('estimates.invoice');

    // ── Orders ───────────────────────────────────────────────────
    Route::get('/orders/export/excel', [OrderController::class, 'exportExcel'])->name('orders.export');
    Route::get('/orders/export/pdf',   [OrderController::class, 'exportPdf'])->name('orders.export.pdf');
    Route::resource('orders', OrderController::class);

    // ── Work Reports ─────────────────────────────────────────────
    Route::get('/work_reports/export/excel', [WorkReportController::class, 'exportExcel'])->name('work_reports.export');
    Route::resource('work_reports', WorkReportController::class);
    Route::get('/work_reports/{workReport}/pdf', [WorkReportController::class, 'generatePdf'])->name('work_reports.pdf');

    // ── Photo Reports ────────────────────────────────────────────
    Route::resource('photo_reports', PhotoReportController::class);
    Route::delete('/photo_reports/photo/{photo}', [PhotoReportController::class, 'deletePhoto'])->name('photo_reports.delete_photo');
    Route::get('/photo_reports/{photoReport}/pdf', [PhotoReportController::class, 'generatePdf'])->name('photo_reports.pdf');

    // ── DB Data Filled Excel Downloads ───────────────────────────
    Route::get('/reports/excel/estimates', [TemplateController::class, 'downloadEstimatesFilled'])->name('reports.estimates');
    Route::get('/reports/excel/orders',    [TemplateController::class, 'downloadOrdersFilled'])->name('reports.orders');
    Route::get('/reports/excel/invoice',   [TemplateController::class, 'downloadInvoiceTemplate'])->name('reports.invoice');
    Route::get('/reports/zip/excel',       [TemplateController::class, 'downloadExcelZip'])->name('reports.excel_zip');
    Route::get('/reports/zip/pdf',         [TemplateController::class, 'downloadPdfZip'])->name('reports.pdf_zip');

    // ── Blank PDF Template Downloads ─────────────────────────────
    // ── Blank template downloads ──────────────────────────────────
    Route::get('/templates/estimates',        [TemplateController::class, 'downloadEstimatesFilled'])->name('templates.estimates');
    Route::get('/templates/orders',           [TemplateController::class, 'downloadOrdersFilled'])->name('templates.orders');
    Route::get('/templates/invoice',          [TemplateController::class, 'downloadInvoiceTemplate'])->name('templates.invoice');
    Route::get('/templates/work-report-pdf',  [TemplateController::class, 'downloadWorkReportPdf'])->name('templates.work_report_pdf');
    Route::get('/templates/photo-report-pdf', [TemplateController::class, 'downloadPhotoReportPdf'])->name('templates.photo_report_pdf');
    Route::get('/templates/photo-cover-pdf',  [TemplateController::class, 'downloadPhotoReportCover'])->name('templates.photo_cover_pdf');
});
