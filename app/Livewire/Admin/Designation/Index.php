<?php

namespace App\Livewire\Admin\Designation;

use App\Models\Designation;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination , WithoutUrlPagination;
    public function delete($id)
    {
        $designation = Designation::findOrFail($id);
        $designation->delete();
        session()->flash('message', 'Designation deleted successfully.');
    }
    public function render()
    {
        return view('livewire.admin.designation.index',
            [
                'designations' => Designation::inCompany()->paginate(10),
            ]
        );
    }
}
