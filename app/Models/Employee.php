<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeeFactory> */
    use HasFactory;
    protected $table = 'employees';
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'designation_id',
    ];

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }


    public function department()
    {
        return $this->hasOneThrough(
            Department::class,
            Designation::class,
            'id', // Foreign key on the designations table...
            'id', // Foreign key on the departments table...
            'designation_id', // Local key on the employees table...
            'department_id' // Local key on the designations table...
        );
    }

    public function company()
    {
        return $this->throughDesignations()->department()->company();
    }
    public function scopeInCompany($query)
    {
        return $query->whereHas('designation', function ($query) {
            $query->InCompany();
        });
    }

    public function salaries()
    {
        return $this->hasMany(Salary::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public function scopeSearchByName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }

    public function getActiveContract($start_date = null, $end_date = null)
    {
        $start_date = $start_date ?? now();
        $end_date = $end_date ?? now();   
        
        return $this->contracts()
            ->where('start_date', '<=', $end_date)
            ->where(function ($query) use ($start_date) {
                $query->where('end_date', '>=', $start_date)
                    ->orWhereNull('end_date');
            })
            ->first();
    }
 
}
