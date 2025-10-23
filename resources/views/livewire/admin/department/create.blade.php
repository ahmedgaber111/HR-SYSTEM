    <div>
        <div class="relative mb-4 w-full max-w-2xl bg-white rounded-lg shadow p-8">
            <flux:heading size="xl">Departments</flux:heading>
            <flux:subheading size="lg">Create New Department</flux:subheading>
            <flux:separator />
            <form wire:submit="save" class="w-full max-w-lg mx-auto my-6 space-y-6">
                <div>
                    <label for="department_name" class="block text-lg font-semibold text-gray-800 mb-1">Department Name</label>
                    <flux:input 
                        wire:model="department.name" 
                        id="department_name" 
                        type="text"
                        placeholder="Enter department name" 
                    />                    
                </div>
                @error('department.company_website')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
                <flux:button type="submit" class="px-8 py-3 bg-blue-500 text-white rounded-lg font-semibold shadow hover:bg-blue-600 transition w-full text-lg">Save</flux:button>
            </form>
        </div>
    </div>
