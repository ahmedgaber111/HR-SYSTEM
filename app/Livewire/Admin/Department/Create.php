<?php

namespace App\Livewire\Admin\Department;

use App\Models\Company;
use Livewire\Component;
use App\Models\Department;

class Create extends Component
{
    public $department;

    public function rules()
    {
        return [
            'department.name'   => 'required|string|max:255',
        ];
    }

    public function mount()
    {
        // Initialize a new department
        $this->department = new Department();
    }

    public function save()
    {
        $this->validate();

        $this->department->company_id = session()->get('company_id');
        $this->department->save();

        session()->flash('success', 'Department created successfully.');
        return $this->redirectIntended(route('departments.index'),true);
    }
    public function render()
    {
        return view('livewire.admin.department.create');
    }
}
