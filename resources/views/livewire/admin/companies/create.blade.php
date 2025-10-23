    <div>
        <div class="relative mb-4 w-full max-w-2xl bg-white rounded-lg shadow p-8">
            <flux:heading size="xl">Companies</flux:heading>
            <flux:subheading size="lg">Create New Company</flux:subheading>
            <flux:separator />
            <form wire:submit.prevent="save" class="w-full max-w-lg mx-auto my-6 space-y-6" enctype="multipart/form-data">
                <div>
                    <label for="name" class="block text-lg font-semibold text-gray-800 mb-1">Company Name</label>
                    <flux:input 
                        wire:model="company.name" 
                        id="company.name" 
                        type="text"
                        placeholder="Enter company name" 
                    />
                    @if($errors->has('company.name'))
                        <span class="text-red-500 text-sm">{{ $errors->first('company.name') }}</span>
                    @endif
                </div>
                <div>
                    <label for="email" class="block text-lg font-semibold text-gray-800 mb-1">Company Email</label>
                    <flux:input 
                        wire:model="company.email" 
                        id="email" 
                        type="email"
                        placeholder="e.g. info@company.com" 
                    />
                    @if($errors->has('company.email'))
                        <span class="text-red-500 text-sm">{{ $errors->first('company.email') }}</span>
                    @endif
                    </div>    <div>
                    <label for="website" class="block text-lg font-semibold text-gray-800 mb-1">Website</label>
                    <flux:input 
                        wire:model="company.website" 
                        id="website" 
                        type="url"
                        placeholder="https://company.com"
                    />
                    @if($errors->has('company.website'))
                        <span class="text-red-500 text-sm">{{ $errors->first('company.website') }}</span>
                    @endif
                </div>
                <div>
                    <label for="logo" class="block text-lg font-semibold text-gray-800 mb-1">Company Logo</label>
                    <flux:input 
                        wire:model="logo" 
                        id="logo" 
                        type="file"
                    />
                    @if($errors->has('logo'))
                        <span class="text-red-500 text-sm">{{ $errors->first('logo') }}</span>
                    @endif
                    @if ($logo)
                        <div class="mt-2">
                            <img src="{{ $logo->temporaryUrl() }}" alt="Logo Preview" class="h-16">
                        </div>
                    @endif
                </div>
                <flux:button type="submit" class="px-8 py-3 bg-blue-500 text-white rounded-lg font-semibold shadow hover:bg-blue-600 transition w-full text-lg">Save</flux:button>
            </form>
        </div>
    </div>
