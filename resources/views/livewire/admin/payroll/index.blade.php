<div class="space-y-6">
    <div class="flex flex-wrap justify-between items-center mb-4">
        <div class="w-full sm:w-auto mb-2 sm:mb-0">
            <flux:heading size="xl">Employees</flux:heading>
            <flux:subheading size="lg">Payrolls for</flux:subheading>
        </div>
        <div class="flex w-full sm:w-auto gap-2">
            <flux:input type="month" name="month" wire:model="monthYear" placeholder="Search for an employee" />
            <flux:button variant="primary" wire:click="generalPayroll">generalPayroll</flux:button>
        </div>
    </div>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6" >
    @forelse($payrolls as $payroll)
        <div class="flex flex-col justify-between bg-[#e0f2fe] text-[#0c4a6e] rounded-xl shadow-lg p-6 border border-black hover:bg-[#bae6fd] transition-all"  wire:click="viewPayroll('{{ $payroll->id }}')">
            <div>
                <h3 class="text-xl font-bold mb-2">
                    {{ $payroll->month_year_formatted }}
                </h3>
                <p class="text-sm font-medium">{{ getCompany()?->name }}</p>
            </div>
            <div class="text-right mt-4">
                <span class="text-2xl font-bold">
                    <sub class="text-sm font-normal text-blue-700">KES</sub>
                    {{ number_format(is_array($payroll) ? ($payroll['salaries']['sum'] ?? 0) : $payroll->salaries?->sum('gross_salary')) }}
                </span>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-10 bg-[#f0f9ff] text-[#0369a1] rounded-xl border border-black">
            <p class="text-lg font-semibold">لا توجد مسيرات رواتب حالية.</p>
        </div>
    @endforelse
</div>

</div>









