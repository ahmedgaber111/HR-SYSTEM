<?php

namespace App\Livewire\Admin\Designation;

use App\Models\Designation;
use Livewire\Component;

class Edit extends Component
{

    public $designation;

    public function rules()
    {
        return [
            'designation.name' => 'required|string|max:255',
            'designation.department_id' => 'required|exists:departments,id',
        ];
    }
    public function mount($id)
    {
        $this->designation = Designation::findOrFail($id);
    }
    public function update()
    {
        $this->validate();
        $this->designation->save();
        session()->flash('message', 'Designation updated successfully.');
        return redirect()->route('designations.index');

    }
    public function render()
    {
        return view('livewire.admin.designation.edit',
            [
                'departments' => \App\Models\Department::inCompany()->get(),
            ]
        );
    }
}
