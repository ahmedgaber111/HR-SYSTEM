<?php

namespace App\Models;

use App\Services\NetPayCalculateService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    /** @use HasFactory<\Database\Factories\SalaryFactory> */
    use HasFactory;
    protected $fillable = [
        'employee_id',
        'payroll_id',
        'gross_salary',
    ];
    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function getBreakDownAttribute()
    {
        return new NetPayCalculateService($this->gross_salary);    
    }

    public function getDeductionAttribute()
    {
        return $this->getBreakDownAttribute()->getDeduction();

    }
    public function getNetPayAttribute()
    {
        return $this->getBreakDownAttribute()->getNetPay();
    }
}
