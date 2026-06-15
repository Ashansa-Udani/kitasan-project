<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estimate extends Model
{
    use HasFactory;

    protected $fillable = [
        'estimate_no', 'branch_no', 'rank_code', 'order_month', 'sales_month',
        'client_name', 'site_name', 'work_name', 'contract_type', 'estimator',
        'amount_estimate', 'cost_estimate', 'gross_profit_estimate', 'amount_decided',
        'gross_profit_decided', 'created_date', 'follow_up', 'remarks', 'status'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class, 'estimate_no', 'estimate_no');
    }

    public function getProfitRateAttribute()
    {
        if ($this->amount_estimate > 0 && $this->cost_estimate > 0) {
            return ($this->amount_estimate - $this->cost_estimate) / $this->amount_estimate;
        }
        return 0;
    }
}