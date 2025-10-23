        <div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #f8f9fa;">
            <form wire:submit.prevent="update" class="p-4 bg-white rounded shadow-sm" style="max-width: 500px; width: 100%;">
                @csrf
                <h4 class="mb-4 text-center">Edit Designation</h4>
                <div class="mb-3" style="padding-bottom: 16px;">
                    <label for="designation_name" class="form-label fw-bold" style="margin-bottom: 8px;">Designation Name</label>
                    <flux:input 
                        id="designation_name"
                        name="designation.name"
                        class="form-control @error('designation.name') is-invalid @enderror"
                        wire:model="designation.name"
                        placeholder="Enter designation name"
                    />
                    @error('designation.name') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                </div>
                <div style="padding-top: 16px;"></div> <!-- Padding between two tags -->        <div class="mb-3">
                    <flux:select 
                        wire:model.live="designation.department_id"
                        label="Department"
                        class="mb-4 @error('designation.department_id') is-invalid @enderror"
                    >
                        <option value="">Select a department</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                        @endforeach
                    </flux:select>
                    @error('designation.department_id') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                </div>

                <div class="text-center">
                    <flux:button type="submit" class="btn btn-primary px-5">Update</flux:button>
                </div>  
            </form>
        </div>