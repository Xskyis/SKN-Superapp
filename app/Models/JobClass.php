<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobClass extends Model
{
    protected $guarded = [];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
