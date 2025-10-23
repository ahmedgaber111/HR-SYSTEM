<div>
    <div class="relative mb-4 w-full">
            <flux:heading size="xl">Designations</flux:heading>            
            <flux:subheading size="lg">Create New Designation</flux:subheading>            
            <flux:separator />
    </div>

    <form wire:submit.prevent="save" class="w-full max-w-lg mx-auto my-6 space-y-6">
        <flux:select 
            wire:model.live="designation.department_id"
            label="Department"
            class="mb-4"
        >
            <option value="">Select a department</option>
            @foreach($departments as $department)
                <option value="{{ $department->id }}">{{ $department->name }}</option>
            @endforeach
        </flux:select>
            <flux:input 
                wire:model.live="designation.name" 
                id="designation_name" 
                type="text"
                placeholder="Enter designation name" 
                label="Designation Name"
            />
            <flux:button variant="primary" type="submit" class="px-8 py-3 w-full text-lg">
                Save 
            </flux:button>
    </form>
</div>