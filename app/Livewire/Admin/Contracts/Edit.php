<?php

namespace App\Livewire\Admin\Contracts;

use App\Models\Contract;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Edit extends Component
{

    public $department_id;
    public $search = '';
    public $contract;


    public function rules()
    {
        return [
            'contract.designation_id'   => 'required|exists:designations,id',
            'contract.employee_id'      => 'required|exists:employees,id',
            'contract.start_date'       => 'required|date',
            'contract.end_date'         => 'date|after_or_equal:contract.start_date',
            'contract.rate'             => 'required|numeric|min:0',
            'contract.rate_type'        => 'required',
            'contract.contract_type'    => 'required',
        ];
    }


    public function mount($id)
    {
        $this->contract = Contract::findOrFail($id);
        $this->search = $this->contract->employee->name ?? '';
        
    }

    public function selectEmployee($id)
    {
        $this->contract->employee_id = $id;
        $this->search = $this->contract->employee->name ?? '';
    }

    public function save()
    {     
        $this->validate();

        if (empty($this->contract->employee->getActiveContract($this->contract->start_date, $this->contract->end_date)))  
        {
            throw ValidationException::withMessages([
                'employee_id' => 'The employee already has an active contract during this period.',
            ]);
        }
        // Set the company_id from the employee
        $this->contract->company_id = session('company_id');
        $this->contract->save(); 
        // Update employee information if changed
        session()->flash('message', 'Contract created successfully.');
        return redirect()->intended(route('contracts.index'));
    }

    public function render()
    { 
        $employees = Employee::inCompany()
            ->searchByName($this->search)
            ->get();       

            $departments = Department::inCompany()->get();            
            $designations = Designation::inCompany()
            ->when($this->department_id, fn($query) =>
                $query->where('department_id', $this->department_id)
            )
            ->get();

        return view('livewire.admin.contracts.edit',[
            'employees' => $employees,
            'departments' => $departments,
            'designations' => $designations,
        ]);
    }

}
