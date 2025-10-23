<div>
    <div class="relative mb-4 w-full">
        <flux:heading size="xl">Departments</flux:heading>
        <flux:subheading size="lg">Departments List {{ getCompany() }}</flux:subheading>
        <flux:separator />
    </div>
    <div class="w-full overflow-x-auto">
        <table class="min-w-full w-full bg-white border border-gray-200">
            <thead>
            <tr class="bg-blue-500">
                <th class="px-4 py-2 border-b">#</th>
                <th class="px-4 py-2 border-b">Employee Details</th>
                <th class="px-4 py-2 border-b">Contract Details</th>
                <th class="px-4 py-2 border-b">Rate</th>
                <th class="px-4 py-2 border-b">Action</th>
            </tr>
            </thead>
            <tbody>
                @foreach($contracts as $key=>$contract)
                    <tr>
                        <td class="px-4 py-2 border-b">{{ $key+1 }}</td>
                        <td class="px-4 py-2 border-b">{{ $contract->employee->name }}
                            <br>
                            <span class="text-gray-600">{{ $contract->employee->email }}</span>
                            <br>
                            <span class="text-gray-600">{{ $contract->employee->phone }}</span> 
                            <br>
                            <span class="text-gray-600">{{ $contract->employee->designation->name }}</span> 
                            <br>
                        </td>
                        <td class="px-4 py-2 border-b">
                            <strong>Start Date:</strong> {{ $contract->start_date }}<br>
                            <strong>End Date:</strong> {{ $contract->end_date }}<br>
                            <strong>Rate:</strong> {{ $contract->rate }}<br>
                        </td>
                        <td class="px-4 py-2 border-b">
                            <strong>Type:</strong> {{ $contract->contract_type }}<br>
                        <td class="px-4 py-2 border-b">
                            <!-- Example actions -->

                            <flux:button size="sm" href="{{ route('contracts.edit', $contract->id) }}" variant="filled" icon="pencil" class="text-blue-600 hover:underline">Edit</flux:button>
                            <flux:button size="sm" color="primary" variant="danger" icon="trash" class="ml-2" wire:click="delete({{ $contract->id }})" style="padding-left:3.5mm;">
                                delete
                            </flux:button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $contracts->links() }}
    </div>
</div>