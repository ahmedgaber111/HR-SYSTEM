<?php

namespace App\Livewire\Admin\Employees;

use Livewire\Component;

class Edit extends Component
{
    public $employees;
    public $department_id;


    protected function rules()
    {
        return [
            'employees.name' => 'required|string|max:255',
            'employees.email' => 'required|email|max:255|unique:employees,email,' . $this->employees->id,
            'employees.phone' => 'required|string|max:20',
            'employees.designation_id' => 'required|exists:designations,id',
            'employees.address'  => 'required|string|max:500',
        ];
    }

    public function mount($id)
    {
        $this->employees = \App\Models\Employee::findOrFail($id);
        $this->department_id = $this->employees->department_id;
    }

    public function edit()
    {
        $this->validate();
        $this->employees->save();
        session()->flash('message', 'Employee updated successfully.');
        return redirect()->intended(route('employees.index'), true);
    }

    public function render()
    {
        return view('livewire.admin.employees.edit', 
            [
                'departments' => \App\Models\Department::inCompany()->get(),
                'designations' => \App\Models\Designation::inCompany()
                    ->where('department_id', $this->employees->department_id)
                    ->get(),
            ]
        );
    }
}