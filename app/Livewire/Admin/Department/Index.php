<?php

namespace App\Livewire\Admin\Department;

use App\Models\Department;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    public function delete($id)
    {        
        $department = Department::find($id);       
        $department->delete();
        session()->flash('success', 'Department deleted successfully.');
    }

    public function render()
    {
        return view('livewire.admin.department.index',
            ['departments' => Department::inCompany()->paginate(10)]);
    }

}
