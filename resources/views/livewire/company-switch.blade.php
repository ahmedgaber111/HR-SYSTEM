<?php

use Illuminate\Support\Facades\URL;
use Livewire\Volt\Component;

new class extends Component {

    public $company;

    public function mount($company)
    {
        $this->company = $company;
    }

    public function selectCompany($id)
    {
        session(['company_id' => $this->company->id]);
        return $this->redirectIntended(URL::previous(),true);
    }

}; ?>

<div>
    <flux:menu.item
        :value="$company->id"
        :checked="session('company_id') == $company->id"
        wire:click="selectCompany({{ $company->id }})"
    >{{ $company->name }}</flux:menu.item>
</div>
 