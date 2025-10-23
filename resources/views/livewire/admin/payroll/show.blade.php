<div class="space-y-6">
    <div class="flex flex-wrap justify-between items-center mb-4">
        <div class="w-full sm:w-auto mb-2 sm:mb-0">
            <flux:heading size="xl">Payroll Details</flux:heading>
            <flux:subheading size="lg">{{ $payroll->month_year_formatted }}</flux:subheading>
        </div>
    </div>

    <div class="overflow-x-auto bg-white rounded-xl shadow-lg p-6 w-full">
        <table class="table-auto w-full border-collapse mt-4">
           <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employee Details</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gross Salary</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NSSF</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NHIF</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">AHL</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PAYE</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Net Pay</th>
                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($payroll->salaries as $salary)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $salary->employee->name }}</div>
                            <div class="text-sm text-gray-500">{{ $salary->employee->designation->name ?? 'N/A' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <sub class="text-xs font-normal text-gray-500">KES</sub> {{ number_format($salary->gross_salary, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <sub class="text-xs font-normal text-gray-500">KES</sub> {{ number_format($salary->breakdown->getNssfDeductions(), 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <sub class="text-xs font-normal text-gray-500">KES</sub> {{ number_format($salary->breakdown->getShifDeductions()  , 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <sub class="text-xs font-normal text-gray-500">KES</sub> {{ number_format($salary->breakdown->getAhlAttribute(), 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <sub class="text-xs font-normal text-gray-500">KES</sub> {{ number_format($salary->breakdown->getPay(), 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-600">
                            <sub class="text-xs font-normal text-green-500">KES</sub> {{ number_format($salary->breakdown->getNetPay(), 2) }}
                        </td>

                        <td >
                            <flux:button  variant="primary" wire:click="generatePaySlip({{ $salary->id }})">Generate Payslip</flux:button>
                        </td>

                    </tr>
                    

                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-10 text-center text-gray-600">
                            <p class="text-lg font-semibold">No salaries found for this payroll.</p>
                            <p class="mt-2 text-sm">Please ensure employees have been assigned to this payroll period.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
