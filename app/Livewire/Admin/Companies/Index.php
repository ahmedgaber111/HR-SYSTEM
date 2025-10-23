<?php

namespace App\Livewire\Admin\Companies;

use App\Models\Company;
use Livewire\Component;
use Livewire\Features\SupportPagination\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination , WithoutUrlPagination;
    
    public function delete($id)
    {
        $company = Company::find($id);
        $company->delete();
        session()->flash('message', 'Company deleted successfully.');
    }

    public function render()
    {
        return view('livewire.Admin.Companies.Index',[
            'companies' => Company::paginate(10),

        ]);
    }
}
