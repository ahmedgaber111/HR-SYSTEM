<?php

namespace App\Livewire\Admin\Designation;

use App\Models\Department;
use App\Models\Designation;
use Livewire\Component;

class Create extends Component
{
    public $designation;

    public function rules()
    {
        return [
            'designation.name' => 'required|string|max:255',
            'designation.department_id' => 'required|exists:departments,id',
        ];
    }


    public function mount()
    {
        // Initialization logic can go here if needed
        $this->designation = new Designation();
    }

    public function save()
    {
        $this->validate();
        $this->designation->save();
        session()->flash('message', 'Designation created successfully.');
        return redirect()->route('designations.index');
    }

    public function render()
    {
        return view('livewire.admin.designation.create',
            [
                'departments' => Department::inCompany()->get(),
            ]
        );
    }
}
