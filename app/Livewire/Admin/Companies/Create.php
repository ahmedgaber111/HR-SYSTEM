<?php

namespace App\Livewire\Admin\Companies;

use App\Models\Company;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Create extends Component
{
    use \Livewire\WithFileUploads;
    public $company;
    public $logo;
   
    public function rules()
    {
        return [
            'company.name' => 'required|string|max:255',
            'company.email' => 'required|email|max:255',
            'company.website' => 'nullable|url|max:255',
            'logo' => 'nullable|image|max:1024', // 1MB Max
        ];
    }


    public function mount()
    {
        // Initialize a new company
        $this->company = new Company();
    }

    public function save()
    {

        $this->validate();
        // Save the company to the database
        if ($this->logo) {
            if ($this->company->logo) {
                Storage::disk('public')->delete($this->company->logo);
            }
            
            $this->company->logo = $this->logo->store('logos', 'public');
        }
        $this->company->save(); 
        $this->company->users()->attach(Auth::user()->id);
        session()->flash('message', 'Company created successfully.');
        return $this->redirectIntended(route('companies.index'), true);
    }
    public function render()
    {
        return view('livewire.admin.companies.create');
    }
}
