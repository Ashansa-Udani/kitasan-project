<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'contract_no', 'branch_no', 'department', 'person', 'estimate_no',
        'invoice_no', 'client_code', 'client_name', 'site_code', 'site_name',
        'project_name', 'work_type', 'contract_amount', 'cost_amount', 'actual_cost',
        'profit_rate', 'issue_month', 'work_complete_date', 'payment_due_date',
        'payment_date', 'sales_date', 'po_number', 'closing_date', 'decision', 'status'
    ];

    public function estimate()
    {
        return $this->belongsTo(Estimate::class, 'estimate_no', 'estimate_no');
    }

    public function workReport()
    {
        return $this->hasOne(WorkReport::class);
    }

    public function photoReport()
    {
        return $this->hasOne(PhotoReport::class);
    }
}