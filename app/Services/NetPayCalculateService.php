<?php

namespace App\Services;

class NetPayCalculateService
{
    /**
     * Create a new class instance.
     */
    public $gross_salary;
    public function __construct($gross_salary)
    {
        $this->gross_salary = $gross_salary;
    }

    public function getNssfDeductions()
    {
        $max = 4230;
        return min($this->gross_salary, $max);
    }
    public function getShifDeductions()
    {
        return max($this->gross_salary * 0.0275,300);
    }

    public function getAhlAttribute()
    {
        return $this->gross_salary * 0.015;
    }

    public function getDeduction()
    {
        return $this->getNssfDeductions() + $this->getShifDeductions() + $this->getAhlAttribute();

    }

    public function getTaxableIncome()
    {
        return $this->gross_salary - $this->getDeduction();
    }

    public function getPay()
    {
        $level1 = [2800 / 12, 0.1];
        $level2 = [3500 / 12, 0.25];
        $level3 = [5000 / 12, 0.3];

        $taxableIncome = $this->getTaxableIncome();
        $pay = 0;

        if ($taxableIncome <= $level1[0]) {
            $pay = $taxableIncome * $level1[1];            
        } else if ($taxableIncome <= $level2[0]) {
            $pay = $level1[0] * $level1[1] + ($taxableIncome - $level1[0]) * $level2[1];
        } else if ($taxableIncome <= $level3[0]) {
            $pay = $level1[0] * $level1[1] + ($level2[0] -
            $level1[0]) * $level2[1] + ($taxableIncome - $level2[0]) *
            $level3[1];
        } else {
            $pay =
            $level1[0] * $level1[1] + ($level2[0] - $level1[0]) *
            $level2[1] + ($level3[0] - $level2[0]) * $level3[1] +
            ($taxableIncome - $level3[0]) * 0.45;
        }
        $relief = 2400;
        $pay = $pay - $relief;
        $pay = round($pay);
        
        return $pay;
        }

        public function getNetPay()
        {
            return $this->getPay() + $this->getDeduction();
        }
}
