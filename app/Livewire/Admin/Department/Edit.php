<?php

namespace App\Livewire\Admin\Department;

use Livewire\Component;

class Edit extends Component
{
    
    public $department;

    public function rules()
    {
        return [
            'department.name'   => 'required|string|max:255',
        ];
    }

    public function mount($id)
    {
        $this->department = \App\Models\Department::findOrFail($id);
    }

    public function update()
    {
        $this->validate();
        $this->department->save();
        session()->flash('success', 'Department updated successfully.');
        return $this->redirectIntended(route('departments.index'),true);
    }
    public function render()
    {
        return view('livewire.admin.department.edit');
    }
}
