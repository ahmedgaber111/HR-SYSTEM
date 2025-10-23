<?php

namespace App\Livewire\Admin\Contracts;

use App\Models\Contract;
use App\Models\Department;
use Livewire\Component;
use Livewire\Features\SupportPagination\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination ,WithoutUrlPagination;

    public $search = '';
    public function delete($id)
    {
        $contract = \App\Models\Contract::findOrFail($id);
        $contract->delete();

        session()->flash('message', 'Contract deleted successfully.');
    }

    public function render()
    {
        return view('livewire.admin.contracts.index',
            [
                'contracts' => Contract::query()
                    ->with(['employee', 'employee.designation', 'designation', 'company']) // Eager load relationships
                    ->inCompany()
                    ->searchByEmployee($this->search)
                    ->orderBy('created_at', 'desc')
                    ->paginate(10)
            ]
        );
    }
}
