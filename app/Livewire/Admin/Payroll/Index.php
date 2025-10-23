<?php

namespace App\Livewire\Admin\Payroll;

use App\Models\Employee;
use App\Models\Payroll;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination , WithoutUrlPagination;

    public $monthYear;
    public $search;
    public function rules()
    {
        return 
        [
            'monthYear' => "required"
        ];
    }

    public function viewPayroll($id)
    {
        $payroll = Payroll::inCompany()->find($id);
        $this->redirectIntended(route('payrolls.Show', $payroll), true);
    }
    public function generalPayroll()
    {
        $this->validate();
        $data = Carbon::parse($this->monthYear);
        if(Payroll::inCompany()->where('month' ,$data->format('m'))->where('year' ,$data->format('y'))->exists())
        {            
            throw ValidationException::withMessages(['monthYear' => "payroll akready exist"]);
        } else {
            $payroll = new Payroll();
            $payroll->month = $data->format('m');
            $payroll->year = $data->format('y');
            $payroll->company_id =  session('company_id');
            $payroll->save();

            foreach(Employee::inCompany()->get() as $employee)
            {
                $contract =$employee->getActiveContract($data->startOfMonth()->toDateString(),$data->startOfYear()->toDateString());
                if ($contract) 
                {
                    $payroll->salaries()->create(
                        [
                            'employee_id'  => $employee->id,
                            'gross_salary' => $contract->getTotalEarnings($data->format('Y-m')),
                        ]
                        );
                }
                $payroll->employee()->attach($employee->id ,['basic_salary' => $employee->basic_salary]);
            }
          session()->flash(['success' => 'payroll generated successfully']);

        }
    }


    public function updatePayroll($id)
    {
        $payroll = Payroll::inCompany()->find($id);
        $payroll->salaries()->delete();

        foreach(Employee::inCompany()->get() as $employee)
        {
            $contract =$employee->getActiveContract($payroll->year );
            if ($contract) 
            {                
                $payroll->salaries()->create(                                   
                    [
                        'employee_id'  => $employee->id,
                        'gross_salary' => $contract->getTotalEarnings($payroll->year . '-' . $payroll->month ),
                    ]
                    );
                }
                $payroll->employee()->attach($employee->id ,['basic_salary' => $employee->basic_salary]);
            }
          session()->flash(['success' => 'payroll generated successfully']);

        }

    public function render()
    {
        return view('livewire.admin.payroll.index', [                
        'payrolls' => Payroll::InCompany()->orderby('year' , 'desc')->orderby('month' , 'desc')->paginate(10),
                ]);
    }
}
