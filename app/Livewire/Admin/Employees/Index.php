<?php

namespace App\Livewire\Admin\Employees;

use App\Models\Employee;
use Livewire\Component;

class Index extends Component
{
    public $employees;
    
    public function mount()
    {
        $this->employees = Employee::with(['department', 'designation'])->get();
    }
    
    public function delete($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();
        session()->flash('message', 'Employee deleted successfully.');
    }
    
    public function render()
    {
        return view('livewire.admin.employees.index',
            [
                'employees' => $this->employees
            ]
        );
    }
}

