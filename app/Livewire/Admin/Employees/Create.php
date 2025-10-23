<?php

namespace App\Livewire\Admin\Employees;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use Livewire\Component;

class Create extends Component
{
    public $employees;
    public $department_id;

    public function rules()
    {
        return [
            'employees.name' => 'required|string|max:255',
            'employees.email' => 'required|email|max:255|unique:employees',
            'employees.phone' => 'required|string|max:20',
            'employees.designation_id' => 'required|exists:designations,id',
            'employees.address'  => 'required|string|max:500',
        ];
    }
    public function mount()
    {
        $this->employees = new Employee();
    }
    public function save()
    {
        
        $this->validate();
        $this->employees->save();
        session()->flash('message', 'Employee created successfully.');

        return redirect()->intended(route('employees.index'), true);
    }

    public function render()
    {

        $this->department_id = isset($this->department_id)
            ? $this->department_id
            : (Department::inCompany()->first()->id ?? null);

        $designation_id = Designation::inCompany()
            ->where('department_id', $this->department_id)->get();            

            return view('livewire.admin.employees.create',
            [
                'departments' => Department::inCompany()->get(),
                'designations' => $designation_id,
            ]
        );
    }
}
