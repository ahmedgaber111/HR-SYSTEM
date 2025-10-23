<div>
    <table class="table-auto w-full border-collapse mt-4">
        <thead>
            <tr class="bg-blue-500">
                <th class="px-4 py-2 text-black">#</th>
                <th class="px-4 py-2 text-black">Designation Name</th>
                <th class="px-4 py-2 text-black">Department</th>
                <th class="px-4 py-2 text-black">Employees Count</th>
                <th class="px-4 py-2 text-black">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($designations as $index => $designation)
                <tr class="hover:bg-blue-50">
                    <td class="border px-4 py-2 text-black">{{ $index + 1 }}</td>
                    <td class="border px-4 py-2 text-black">{{ $designation->name }}</td>
                    <td class="border px-4 py-2 text-black">{{ $designation->department->name ?? 'N/A' }}</td>
                    <td class="border px-4 py-2 text-black">{{ $designation->employees_count ?? 0 }}</td>
                    <td class="border px-4 py-2 text-black">
                        <flux:button 
                            as="a"
                            href="{{ route('designations.edit', $designation) }}" 
                            class="text-blue-500 hover:underline mr-2 bg-blue-500 text-white"
                            type="button"
                        >
                            Edit
                        </flux:button>
                        <flux:button 
                            wire:click="delete({{ $designation->id }})" 
                            class="text-red-600 hover:underline"
                            type="button"
                        >
                            Delete
                        </flux:button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="border px-4 py-2 text-center text-black">No designations found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>