<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollOvertime extends Model
{
    protected $guarded = [];

    protected $casts = [
        'overtime_date' => 'date',
    ];

    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }

    public function overtimeRequest()
    {
        return $this->belongsTo(OvertimeRequest::class);
    }
}
