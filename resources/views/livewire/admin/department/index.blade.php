<div>
    <div class="relative mb-4 w-full">
        <flux:heading size="xl">Departments</flux:heading>
        <flux:subheading size="lg">Departments List {{ getCompany()->name }}</flux:subheading>
        <flux:separator />
    </div>
    <div class="w-full overflow-x-auto">
        <table class="min-w-full w-full bg-white border border-gray-200">
            <thead>
                <tr>
                    <th class="px-4 py-2 border-b">Department</th>
                    <th class="px-4 py-2 border-b">Number of Designations</th>
                    <th class="px-4 py-2 border-b">Number of Employees</th>
                    <th class="px-4 py-2 border-b">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($departments as $key=>$department)
                    <tr>
                        <td class="px-4 py-2 border-b">{{ $key+1 }}</td>
                        <td class="px-4 py-2 border-b">{{ $department->name }}</td>
                        <td class="px-4 py-2 border-b">{{ $department->designations->count() }}</td>
                        <td class="px-4 py-2 border-b">{{ $department->designations->flatMap->employees->count() }}</td>
                        <td class="px-4 py-2 border-b">
                            <!-- Example actions -->
                            <flux:button variant="filled" icon="pencil" href="{{ route('departments.edit', $department->id) }}" class="text-black">Edit</flux:button>
                        <flux:button variant="danger" icon="trash" wire:click="delete({{ $department->id }})">Delete</flux:button>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $departments->links() }}
    </div>
</div>