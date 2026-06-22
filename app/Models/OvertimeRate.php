<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OvertimeRate extends Model
{
    protected $guarded = [];

    protected $casts = [
        'effective_from' => 'date',
        'effective_until' => 'date',
        'is_active' => 'boolean',
    ];

    public function jobClass()
    {
        return $this->belongsTo(JobClass::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
