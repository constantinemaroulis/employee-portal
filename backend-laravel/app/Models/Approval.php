<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Approval extends Model
{
    use HasFactory;
    protected $fillable = ['request_type', 'request_id', 'approver_id', 'role', 'status', 'comments'];

    public function approver()
    {
        return $this->belongsTo(Employee::class, 'approver_id');
    }
    
    public function request()
    {
        return $this->morphTo(null, 'request_type', 'request_id');
    }
}

