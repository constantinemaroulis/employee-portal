<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Paystub extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_id', 'payroll_id', 'pay_date', 'gross', 'net', 'taxes', 'deductions', 'pdf_path'
    ];

    protected $casts = [
        'deductions' => 'array',
        'pay_date' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
