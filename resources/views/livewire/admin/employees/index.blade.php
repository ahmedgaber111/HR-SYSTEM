<div>
    <table class="table-auto w-full border-collapse mt-4">
        <thead>
            <tr class="bg-blue-500">
                <th class="px-4 py-2 text-black">Name</th>
                <th class="px-4 py-2 text-black">Email</th>
                <th class="px-4 py-2 text-black">Phone</th>
                <th class="px-4 py-2 text-black">Address</th>
                <th class="px-4 py-2 text-black">Designation ID</th>
                <th class="px-4 py-2 text-black">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $employee)
                <tr class="hover:bg-blue-50">
                    <td class="border px-4 py-2 text-black">{{ $employee->name }}</td>
                    <td class="border px-4 py-2 text-black">{{ $employee->email }}</td>
                    <td class="border px-4 py-2 text-black">{{ $employee->phone }}</td>
                    <td class="border px-4 py-2 text-black">{{ $employee->address }}</td>
                    <td class="border px-4 py-2 text-black">{{ $employee->designation_id }}</td>
                    <td class="border px-4 py-2">
                        <flux:button variant="filled" icon="pencil" href="{{ route('employees.edit', $employee->id) }}" class="text-black">Edit</flux:button>
                        <flux:button variant="danger" icon="trash" wire:click="delete({{ $employee->id }})" onclick="return confirm('Are you sure you want to delete this employee?')">Delete</flux:button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="border px-4 py-2 text-center text-black">No employees found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
