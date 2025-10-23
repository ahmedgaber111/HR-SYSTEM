<div>
    <div class="relative mb-4 w-full blue" style="padding-left:9cm;">        
        <flux:heading size="xl">Create Contract</flux:heading>
    </div>
        <flux:separator />

    <form wire:submit.prevent="save" class="w-full max-w-lg mx-auto my-6 space-y-6">

    <div class="w-full mb-4" style="padding-right:3.5cm;">
            <flux:input 
                wire:model.live="search" 
                id="employee_name" 
                type="search"
                placeholder="Enter full name" 
                label="Employee Name"/>                                    
            @if($search != '' &&  $employees->count() > 0)
            <div class="absolute z-10 w-full bg-white border border-gray-300 rounded shadow-lg">
                <ul class="w-full">
                    @foreach($employees as $employee)
                        <li wire:click="selectEmployee({{ $employee->id }})" >
                            {{ $employee->name }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

    </div>


    <div class="flex space-x-4" style="padding-right:3.5cm;">
    <div class="w-full" style="padding-left:3mm;">
            <flux:input                
                wire:model="contract.contract_type"
                id="contract_contract_type"
                label="Contract Type"
                placeholder="Select contract type"
                type="text"
                >
            </flux:input>
        </div>
    
    </div>




    <div class="flex space-x-4" style="padding-right:3.5cm;">
    <div class="w-full" style="padding-right:2mm;">
            <flux:input                
                wire:model="contract.start_date"
                id="contract_start_date"
                label="Start Date"
                placeholder="Select start date"
                type="date"
                >
            </flux:input>
        </div>


    <div class="w-full" style="padding-left:3mm;">
            <flux:input                
                wire:model="contract.end_date"
                id="contract_end_date"
                label="End Date"
                placeholder="Select end date"
                type="date"
                >
            </flux:input>
        </div>
    
    </div>













    <div class="flex space-x-4" style="padding-right:3.5cm;">


    <div class="w-full" style="padding-right:2mm;">
            <flux:input                
                wire:model="contract.rate"
                id="contract_rate"
                label="Rate"
                placeholder="Enter rate"
                type="text"
                >
            </flux:input>
        </div>


    <div class="w-full" style="padding-left:3mm;">
            <flux:input                
                wire:model="contract.rate_type"
                id="contract_rate_type"
                label="Rate Type"
                placeholder="Select rate type"
                type="text"
                >
            </flux:input>
        </div>
    
    </div>



    <div class="flex space-x-4" style="padding-right:3.5cm;">

    <div class="w-full" style="padding-right:2mm;">
            <flux:select
                wire:model="department_id"
                id="employee_department"
                label="Department"
                placeholder="Select department"
            >
            <option value="">Select department</option>
            @forelse($departments as $dept)
            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
            @empty
            <option disabled selected> not founds   </option>
            @endforelse            
        </flux:select>
        </div>

        <div class="w-full" style="padding-left:2mm;">
            <flux:select
                wire:model="contract.designation_id"
                id="contract_designation"
                label="Designation"
                placeholder="Select designation">
                <option value="">Select designation</option>
                @forelse($designations as $designation)
                <option value="{{ $designation->id }}">{{ $designation->name }}</option>
                @empty
                <option disabled selected> not founds   </option>
                @endforelse
            </flux:select>
        </div>
    
    </div>




























    <div class="flex space-x-4">
        <div class="w-1/2" style="padding-right:3cm;">
            <flux:button variant="primary" type="submit" class="px-8 py-3 w-full text-lg">
                Create Employee
            </flux:button>
        </div>
    </div>

</form>
</div>








