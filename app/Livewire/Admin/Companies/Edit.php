<?php

namespace App\Livewire\Admin\Companies;

use App\Models\Company; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;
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
    public function mount($id)
    {
        $this->company = Company::find($id);
    }

    public function update()
    {
        $this->validate();
        // Save the company to the database
        if ($this->logo) {
            // Delete old logo if exists
            if ($this->company->logo) {
                Storage::disk('public')->delete($this->company->logo);
                $this->company->logo = $this->logo->store('logos', 'public');
            }
            $this->company->logo = $this->logo->store('logos', 'public');
        }
        $this->company->save();
        session()->flash('success', 'Company updated successfully.');
        return $this->redirectIntended(route('companies.index'),true);
    }
    public function render()
    {
        if (!Auth::user()->companies->contains($this->company->id)) {
            abort(403 , " you Cannot Edit this Company" );
        }
        return view('livewire.admin.companies.edit');
    }
}
