<?php

use App\Models\Company;

if (!function_exists('getCompany')) {
    function getCompany()
    {
      return  Company::find(session()->get('company_id'));
    }
}
