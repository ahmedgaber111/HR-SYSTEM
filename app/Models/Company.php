<?php

namespace App\Models;
 
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    /** @use HasFactory<\Database\Factories\CompanyFactory> */
    use HasFactory;
    protected $fillable = [
        'name',
        'email',
        'website',
        'logo',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'company_users', 'company_id', 'user_id');
    }

    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    public function designations()
    {
        return $this->throughDepartments()->hasMany(Designation::class);
    }
    public function getlogoAttribute()
    {
        return $this->attributes['logo'] ? asset('storage/' . $this->attributes['logo']) : asset('images/default.png');
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function scopeForUser($query)
    {
        return $query->whereHas('users', function ($query) {
            $query->where('id', Auth::user()->id );
        });
    }
    
}
