<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    /** @use HasFactory<\Database\Factories\ContractFactory> */
    use HasFactory;
    protected $fillable = [
        'employee_id',
        'company_id',
        'designation_id',
        'contract_type',
        'start_date',
        'end_date',
        'rate',
        'rate_type',
        'status'
    ];


    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    public function scopeInCompany($query)
    {
        return $query->whereHas('designation', function ($query) {
            $query->InCompany();
        });
    }

    public function getDuration()
    {
      return  Carbon::parse($this->start_date->diffInMonths($this->end_date));
    }

    public function scopeSearchByEmployee($query, $search)
    {
        if (empty($search)) {
            return $query;
        }
        
        return $query->whereHas('employee', function ($query) use ($search) {
            $query->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
        });
    }

    public function getTotalEarnings($monthYear = null)
    { 
        $this->rate_type = $this->rate_type == 'monthly' ? $this->rate : $this->rate * Carbon::parse($monthYear)->daysInMonth;
    }
 
}
