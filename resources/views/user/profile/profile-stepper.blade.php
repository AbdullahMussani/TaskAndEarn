<div class="max-w-4xl mx-auto p-6">
    <div class="flex justify-between items-center mb-10">
        @php
            $steps = ['Personal Details', 'KYC Details', 'Account Details'];
        @endphp
        @foreach($steps as $index => $label)
            <div class="flex items-center w-full">
                <div class="flex flex-col items-center text-center w-28">
                    <div class="rounded-full h-10 w-10 flex items-center justify-center 
                        {{ $step >= $index ? 'bg-yellow-400 text-white' : 'bg-gray-300' }}">
                        <i class="{{ $index == 0 ? 'fas fa-user' : ($index == 1 ? 'fas fa-id-card' : 'fas fa-university') }}"></i>
                    </div>
                    <span class="text-xs font-bold mt-2">{{ $label }}</span>
                </div>
                @if(!$loop->last)
                    <div class="flex-auto border-t-2 {{ $step > $index ? 'border-yellow-400' : 'border-gray-300' }}"></div>
                @endif
            </div>
        @endforeach
    </div>

    @if ($step === 0)
        <div>
            <label>Full Name</label>
            <input type="text" wire:model.defer="name" class="form-input w-full mb-4">
            <label>Email</label>
            <input type="email" wire:model.defer="email" class="form-input w-full">
        </div>
    @elseif ($step === 1)
        <div>
            <label>CNIC</label>
            <input type="text" wire:model.defer="cnic" class="form-input w-full mb-4">
            <label>CNIC Front</label>
            <input type="file" wire:model="cnic_front" class="form-input w-full mb-4">
            <label>CNIC Back</label>
            <input type="file" wire:model="cnic_back" class="form-input w-full">
        </div>
    @elseif ($step === 2)
        <div>
            <label>Withdrawal Method</label>
            <select wire:model="withdrawal_method" class="form-input w-full mb-4">
                <option value="">Select</option>
                <option value="easypaisa">Easypaisa</option>
                <option value="jazzcash">JazzCash</option>
                <option value="bank">Bank</option>
            </select>
            <label>Account Number</label>
            <input type="text" wire:model.defer="account_number" class="form-input w-full">
        </div>
    @endif

    <div class="flex justify-between mt-6">
        @if ($step > 0)
            <button wire:click="prevStep" class="btn btn-secondary">Back</button>
        @endif
        @if ($step < 2)
            <button wire:click="nextStep" class="btn btn-primary">Next</button>
        @else
            <button wire:click="submit" class="btn btn-success">Finish</button>
        @endif
    </div>
</div>