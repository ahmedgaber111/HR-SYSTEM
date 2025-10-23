<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company_User extends Model
{
    protected $table = 'company_user';
    /** @use HasFactory<\Database\Factories\CompanyUserFactory> */
    use HasFactory;
}
