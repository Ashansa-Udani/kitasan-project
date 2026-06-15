<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OrdersExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return Order::latest()->get();
    }

    public function headings(): array
    {
        return [
            'ID', '契約番号', '枝番', '部門', '担当者', '見積番号', '請求書番号',
            '顧客コード', '顧客名', '現場コード', '現場名', '工事名称', '工事種別',
            '契約金額', '原価', '実行原価', '利益率', '発行月', '工事完了日',
            '支払期日', '支払日', '売上日', 'PO番号', '締切日', '決定', 'ステータス',
            '作成日', '更新日',
        ];
    }

    public function map($order): array
    {
        return [
            $order->id,
            $order->contract_no,
            $order->branch_no,
            $order->department,
            $order->person,
            $order->estimate_no,
            $order->invoice_no,
            $order->client_code,
            $order->client_name,
            $order->site_code,
            $order->site_name,
            $order->project_name,
            $order->work_type,
            $order->contract_amount,
            $order->cost_amount,
            $order->actual_cost,
            $order->profit_rate ? number_format($order->profit_rate * 100, 1).'%' : '',
            $order->issue_month,
            $order->work_complete_date,
            $order->payment_due_date,
            $order->payment_date,
            $order->sales_date,
            $order->po_number,
            $order->closing_date,
            $order->decision,
            $order->status,
            $order->created_at?->format('Y/m/d'),
            $order->updated_at?->format('Y/m/d'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'D9E1F2'],
                ],
            ],
        ];
    }
}
