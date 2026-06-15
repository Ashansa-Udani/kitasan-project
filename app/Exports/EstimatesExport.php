<?php

namespace App\Exports;

use App\Models\Estimate;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EstimatesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Estimate::all();
    }

    public function headings(): array
    {
        return [
            'ID', '見積番号', '枝番', 'ランク', '受注月', '売上月', '提出先', '現場名',
            '工事名称', '契約区分', '見積作成者', '見積金額', '原価', '見積粗利益',
            '決定金額', '決定粗利益', '作成日付', 'ステータス'
        ];
    }

    public function map($estimate): array
    {
        return [
            $estimate->id,
            $estimate->estimate_no,
            $estimate->branch_no,
            $estimate->rank_code,
            $estimate->order_month,
            $estimate->sales_month,
            $estimate->client_name,
            $estimate->site_name,
            $estimate->work_name,
            $estimate->contract_type,
            $estimate->estimator,
            $estimate->amount_estimate,
            $estimate->cost_estimate,
            $estimate->gross_profit_estimate,
            $estimate->amount_decided,
            $estimate->gross_profit_decided,
            $estimate->created_date,
            $estimate->status,
        ];
    }
}