<?php

namespace App\Services;

use App\Models\Estimate;
use App\Models\Order;
use PhpOffice\PhpSpreadsheet\IOFactory;
use ZipArchive;

class TemplateExportService
{
    private string $templatePath;

    public function __construct()
    {
        $this->templatePath = storage_path('app/templates/');
        $tmpDir = storage_path('app/temp/');
        if (!is_dir($tmpDir)) mkdir($tmpDir, 0755, true);
    }

    // ────────────────────────────────────────────────────────────────
    // ESTIMATES  →  令和7年度見積一覧表(KiTASAN).xlsx
    // Row 1 = headers, Row 2+ = data
    // Formula columns: N, Q, R, V, W, X — preserve these
    // Data columns:    A,B,C,D,E,F,G,H,I,J,K,L,M,O,P,S,T,U,Y
    // ────────────────────────────────────────────────────────────────
    public function fillEstimatesTemplate(): string
    {
        $spreadsheet = IOFactory::load($this->templatePath . 'estimates_template.xlsx');
        $ws = $spreadsheet->getSheetByName('一覧表');

        $estimates = Estimate::orderBy('estimate_no')->get();
        $lastRow = $ws->getHighestDataRow();

        // Clear existing data rows (keep row 1 = header, keep formulas)
        for ($r = 2; $r <= $lastRow; $r++) {
            foreach (['A','B','C','D','E','F','G','H','I','J','K','L','M','O','P','S','T','U','Y'] as $col) {
                $ws->getCell("{$col}{$r}")->setValue(null);
            }
        }

        // Fill DB data from row 2
        $row = 2;
        foreach ($estimates as $est) {
            $ws->setCellValue("A{$row}", $est->branch_no);
            $ws->setCellValue("B{$row}", $est->order_month);
            $ws->setCellValue("C{$row}", $est->sales_month);
            $ws->setCellValue("D{$row}", $est->rank_code);
            $ws->setCellValue("E{$row}", $est->estimate_no);
            $ws->setCellValue("F{$row}", $est->branch_no);
            $ws->setCellValue("G{$row}", $est->contract_type);
            $ws->setCellValue("I{$row}", $est->client_name);
            $ws->setCellValue("J{$row}", $est->site_name);
            $ws->setCellValue("K{$row}", $est->work_name);
            $ws->setCellValue("L{$row}", $est->estimator);
            $ws->setCellValue("M{$row}", $est->amount_estimate);
            $ws->setCellValue("O{$row}", $est->cost_estimate);
            $ws->setCellValue("P{$row}", $est->amount_decided);
            $ws->setCellValue("S{$row}", $est->created_date);
            $ws->setCellValue("T{$row}", $est->follow_up);
            $ws->setCellValue("U{$row}", $est->remarks);
            $row++;
        }

        $out = storage_path('app/temp/estimates_filled.xlsx');
        IOFactory::createWriter($spreadsheet, 'Xlsx')->save($out);
        return $out;
    }

    // ────────────────────────────────────────────────────────────────
    // ORDERS  →  R7年度 受注一覧表（KiTASAN）.xlsx
    // Row 1-3 = headers, Row 4+ = data
    // ────────────────────────────────────────────────────────────────
    public function fillOrdersTemplate(): string
    {
        $spreadsheet = IOFactory::load($this->templatePath . 'orders_template.xlsx');
        $ws = $spreadsheet->getSheetByName('保守以外');

        $orders = Order::orderBy('contract_no')->get();
        $lastRow = $ws->getHighestDataRow();

        // Clear existing data rows (keep rows 1-3 = headers)
        $dataCols = ['A','B','C','D','E','F','G','H','I','J','K','L','M','N','O',
                     'P','Q','R','S','T','U','V','W','X','Y','Z','AA','AB','AC',
                     'AD','AE','AF','AG','AH','AI','AJ','AL'];
        for ($r = 4; $r <= $lastRow; $r++) {
            foreach ($dataCols as $col) {
                $ws->getCell("{$col}{$r}")->setValue(null);
            }
        }

        // Fill DB data from row 4
        $row = 4;
        foreach ($orders as $order) {
            $ws->setCellValue("A{$row}", $order->contract_no);
            $ws->setCellValue("B{$row}", $order->branch_no);
            $ws->setCellValue("C{$row}", $order->department);
            $ws->setCellValue("D{$row}", $order->person);
            $ws->setCellValue("E{$row}", $order->estimate_no);
            $ws->setCellValue("F{$row}", $order->invoice_no);
            $ws->setCellValue("G{$row}", $order->issue_month);
            $ws->setCellValue("J{$row}", $order->client_code);
            $ws->setCellValue("K{$row}", $order->client_name);
            $ws->setCellValue("L{$row}", $order->site_code);
            $ws->setCellValue("M{$row}", $order->site_name);
            $ws->setCellValue("N{$row}", $order->project_name);
            $ws->setCellValue("O{$row}", $order->work_type);
            $ws->setCellValue("P{$row}", $order->contract_amount);
            $ws->setCellValue("Q{$row}", $order->cost_amount);
            $ws->setCellValue("R{$row}", $order->actual_cost);
            $ws->setCellValue("S{$row}", $order->profit_rate);
            $ws->setCellValue("T{$row}", $order->issue_month);
            $ws->setCellValue("U{$row}", $order->work_complete_date);
            $ws->setCellValue("V{$row}", $order->payment_due_date);
            $ws->setCellValue("W{$row}", $order->payment_date);
            $ws->setCellValue("X{$row}", $order->sales_date);
            $ws->setCellValue("Y{$row}", $order->po_number ? '〇' : '×');
            $ws->setCellValue("Z{$row}", $order->po_number);
            $ws->setCellValue("AA{$row}", $order->closing_date);
            $ws->setCellValue("AB{$row}", $order->decision);
            $row++;
        }

        $out = storage_path('app/temp/orders_filled.xlsx');
        IOFactory::createWriter($spreadsheet, 'Xlsx')->save($out);
        return $out;
    }

    // ────────────────────────────────────────────────────────────────
    // INVOICE  →  original template そのまま (VLOOKUP-based, can't fill from DB)
    // ────────────────────────────────────────────────────────────────
    public function getInvoiceTemplate(): string
    {
        return $this->templatePath . 'invoice_template.xlsx';
    }

    // ────────────────────────────────────────────────────────────────
    // ZIP helpers
    // ────────────────────────────────────────────────────────────────
    public function zipExcel(): string
    {
        $files = [
            '令和7年度見積一覧表(KiTASAN).xlsx' => $this->fillEstimatesTemplate(),
            'R7年度_受注一覧表(KiTASAN).xlsx'   => $this->fillOrdersTemplate(),
            'R7年度_請求書.xlsx'                 => $this->getInvoiceTemplate(),
        ];
        return $this->createZip($files, 'Excel_Reports_' . date('Ymd') . '.zip');
    }

    public function zipPdf(): string
    {
        $files = [
            '作業報告書.pdf' => $this->templatePath . 'work_report_template.pdf',
            '写真報告書.pdf' => $this->templatePath . 'photo_report.pdf',
            '報告書表紙.pdf' => $this->templatePath . 'photo_report_cover.pdf',
        ];
        return $this->createZip($files, 'PDF_Reports_' . date('Ymd') . '.zip');
    }

    private function createZip(array $files, string $zipName): string
    {
        $zipPath = storage_path("app/temp/{$zipName}");
        $zip = new ZipArchive();
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        foreach ($files as $name => $path) {
            if (file_exists($path)) {
                $zip->addFile($path, $name);
            }
        }
        $zip->close();
        return $zipPath;
    }
}
