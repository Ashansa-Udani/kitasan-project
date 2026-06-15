<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'report_no', 'report_date', 'work_date_start', 'work_date_end',
        'worker_name', 'work_description', 'equipment_info', 'remarks'
    ];

    protected $casts = [
        'report_date' => 'date',
        'work_date_start' => 'date',
        'work_date_end' => 'date',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}