<div>
    <table class="table-auto w-full border-collapse mt-4">
        <thead>
            <tr class="bg-blue-500">
                <th class="px-4 py-2 text-black">Name</th>
                <th class="px-4 py-2 text-black">Email</th>
                <th class="px-4 py-2 text-black">Website</th>
                <th class="px-4 py-2 text-black">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($companies as $company)
                <tr class="hover:bg-blue-50">
                    <td class="border px-4 py-2 text-black">{{ $company->name }}</td>
                    <td class="border px-4 py-2 text-black">{{ $company->email }}</td>
                    <td class="border px-4 py-2 text-black">{{ $company->website }}</td>
                    <td class="border px-4 py-2">
                        <!-- Example actions -->
                        <flux:button variant="filled" icon="pencil" href="{{ route('companies.edit', $company->id) }}" class="text-black">Edit</flux:button>
                        <flux:button variant="danger" icon="trash" wire:click="delete({{ $company->id }})" onclick="return confirm('Are you sure you want to delete this company?')">Delete</flux:button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="border px-4 py-2 text-center text-black">No companies found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
