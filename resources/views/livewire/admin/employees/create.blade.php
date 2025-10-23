<div>
    <div class="relative mb-4 w-full">
        <flux:heading size="xl">Employees</flux:heading>
        <flux:subheading size="lg">Create New Employee</flux:subheading>
        <flux:separator />
    </div>

    <form wire:submit.prevent="save" class="w-full max-w-lg mx-auto my-6 space-y-6">

    <div class="flex space-x-4">
        <div class="w-1/2" style="padding-right:2mm;">
            <flux:input 
                wire:model="employees.name" 
                id="employee_name" 
                type="text"
                placeholder="Enter full name" 
                label="Full Name"
            />                
        </div>

        <div class="w-1/2" style="padding-left:2mm;">
            <flux:input 
                wire:model="employees.phone" 
                id="employee_phone" 
                type="text"
                placeholder="Enter phone number" 
                label="Phone Number"
            />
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
            @if(isset($departments) && count($departments))
            @foreach($departments as $dept)
            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
            @endforeach
            @endif
            </flux:select>
        </div>

        <div class="w-full" style="padding-left:2mm;">
            <flux:select
                wire:model="employees.designation_id"
                id="employee_designation"
                label="Designation"
                placeholder="Select designation">

                <option value="">Select designation</option>

                @if(isset($designations) && count($designations))
                    @foreach($designations as $designation)
                        <option value="{{ $designation->id }}">{{ $designation->name }}</option>
                    @endforeach
                @endif
            </flux:select>
        </div>
    
    </div>

    <div class="flex space-x-4" style="padding-right:3.5cm;">
            <div class="w-full" style="padding-right:3mm;">
                    <flux:input 
                    wire:model.live="employees.email" 
                    id="email" 
                    type="email"
                    placeholder="Enter email address"                 
                    label="Email Address"
                                />
        </div>

    </div>

    <div class="flex space-x-4" style="padding-right:3.5cm;">

    <div class="w-full" >
            <flux:input 
                wire:model.live="employees.address" 
                id="employee_address" 
                type="text"
                placeholder="Enter address" 
                label="Address"
            />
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