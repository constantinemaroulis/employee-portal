<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['first_name','last_name','email','manager_id','office_manager_id','is_ceo','yearly_salary'];

    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    public function officeManager()
    {
        return $this->belongsTo(Employee::class, 'office_manager_id');
    }

    public function vacationRequests()
    {
        return $this->hasMany(VacationRequest::class);
    }

    public function paystubs()
    {
        return $this->hasMany(Paystub::class);
    }
}

