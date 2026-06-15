<?php

namespace App\Exports;

use App\Models\WorkReport;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class WorkReportsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return WorkReport::with('order')->latest()->get();
    }

    public function headings(): array
    {
        return [
            'ID', '報告書番号', '契約番号', '工事名称', '現場名',
            '報告日', '作業開始日', '作業終了日', '作業担当者',
            '作業内容', '機器情報', '特記事項', '作成日', '更新日',
        ];
    }

    public function map($report): array
    {
        return [
            $report->id,
            $report->report_no,
            $report->order?->contract_no,
            $report->order?->project_name,
            $report->order?->site_name,
            $report->report_date?->format('Y/m/d'),
            $report->work_date_start?->format('Y/m/d'),
            $report->work_date_end?->format('Y/m/d'),
            $report->worker_name,
            $report->work_description,
            $report->equipment_info,
            $report->remarks,
            $report->created_at?->format('Y/m/d'),
            $report->updated_at?->format('Y/m/d'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E2EFDA'],
                ],
            ],
        ];
    }
}
