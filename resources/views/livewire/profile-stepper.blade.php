<div> {{-- START OF WRAPPER --}}

    {{-- Stepper UI --}}
    <div class="flex justify-between items-center mb-10">
        @php
            $steps = [
                ['icon' => 'fas fa-user', 'label_en' => 'PERSONAL DETAILS'],
                ['icon' => 'fas fa-id-card', 'label_en' => 'KYC DETAIL'],
                ['icon' => 'fas fa-wallet', 'label_en' => 'ACCOUNT DETAIL'],
            ];
        @endphp

        @foreach ($steps as $index => $stepItem)
            <div class="flex flex-1 items-center justify-center relative">
                <div class="flex flex-col items-center text-center">
                    <div
                        wire:click="goToStep({{ $index }})"
                        class="cursor-pointer rounded-full h-12 w-12 flex items-center justify-center text-white text-lg 
                            {{ $step >= $index ? 'bg-yellow-400' : 'bg-gray-300' }}">
                        <i class="{{ $stepItem['icon'] }}"></i>
                    </div>
                    <div class="mt-2 text-sm font-semibold text-black">
                        {{ $stepItem['label_en'] }}
                    </div>
                </div>
                @if (!$loop->last)
                    <div class="absolute top-6 left-full w-full h-1 {{ $step > $index ? 'bg-yellow-400' : 'bg-gray-300' }}"></div>
                @endif
            </div>
        @endforeach
    </div>
    <form wire:submit.prevent="nextStep" enctype="multipart/form-data">

    {{-- Step 1 --}}
    @if ($step === 0)
        <div>
            <div class="row">
                <div class="col-md-6">
                    <div class=" mb-2">
                    <label>Name</label>
                    <input type="text" wire:model.defer="name" @if($name) @endif class="form-control" />
                    @error('name') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class=" mb-2">
                    <label>Email</label>
                    <input type="email" @if($email) disabled @endif wire:model.defer="email" class="form-control" />
                    @error('email') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class=" mb-2">
                    <label>Username</label>
                    <input type="text" @if($username) disabled @endif wire:model.defer="username" class="form-control" />
                    @error('username') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="col-md-6">
                <div class="mb-4">
                    <label for="phone" class="block font-semibold mb-1">Phone Number <span class="text-red-500">*</span></label>
                    <fieldset class="input-icon w-full" wire:ignore>
                        <input type="tel" id="phone" class="form-control" />
                    </fieldset>
                    <input type="hidden" wire:model="phone_number" id="phone_hidden" />
                    <input type="hidden" wire:model="dial_code" id="dial_code" />
                    <input type="hidden" wire:model="country_name" id="country_name" />

                    @error('phone_number') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                </div>
                </div>
            </div>
           
        </div>
    @endif

    {{-- Step 2 --}}
    @if ($step === 1)
        <div>
        <div class="row">
    <div class="col-md-6 mt-16">
        <div class="form-group">
            <label class="form-label" for="">Full Name <span class="text-danger">(As per Identity)</span></label>
            <input type="text" class="form-control" wire:model="full_name" required>
            @error('full_name') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="col-md-6 mt-16">
        <div class="form-group">
            <label class="form-label" for="">Whatsapp Number <span class="text-danger">*</span></label>
            <input type="number" class="form-control" wire:model="whatsapp" value="{{ Auth::user()->phone_number ?? '' }}" required>
            @error('whatsapp') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="col-md-6 mt-16">
        <div class="form-group">
            <label class="form-label" for="">Identity Type <span class="text-danger">*</span></label>
            <select  class="form-select" wire:model="identity_type" required>
                <option value="identity_card">Identity Card</option>
                <option value="passport">Passport</option>
                <option value="driving_license">Driving License</option>
            </select>
            @error('identity_type') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="col-md-6 mt-16">
        <div class="form-group">
            <label class="form-label" for="">Identity Number <span class="text-danger">*</span></label>
            <input type="number" class="form-control" wire:model="identity_number"  required>
            @error('identity_number') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="col-md-6 mt-16">
        <div class="form-group">
            <label class="form-label" for="">Identity Picture (Front Side) <span class="text-danger">*</span></label>
          
            <input type="file" class="form-control" wire:model="identity_front_side" accept="image/*">
            @if ($identity_front_side)
            <img src="{{ $identity_front_side->temporaryUrl() }}" width="100">
            @endif
            @error('identity_front_side') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="col-md-6 mt-16">
        <div class="form-group">
            <label class="form-label" for="">Identity Picture (Back Side) <span class="text-danger">*</span></label>
            <input type="file" class="form-control" wire:model="identity_back_side" accept="image/*">

            @if ($identity_back_side)
            <img src="{{ $identity_back_side->temporaryUrl() }}" width="100">
            @endif
            @error('identity_back_side') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="col-md-6 mt-16">
        <div class="form-group">
            <label class="form-label" for="">Country <span class="text-danger">*</span></label>
            <select  class="form-select" wire:model="country" required>
                <option hidden value="Pakistan">Pakistan</option>
                @foreach($countries as $data)
                    <option value="{{ $data->name }}">{{ $data->name }}</option>
                @endforeach
            </select>
            @error('country') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>

    <div class="col-md-6 mt-16">
        <div class="form-group">
            <label class="form-label" for="">City <span class="text-danger">*</span></label>
            <input type="text" class="form-control"  wire:model="city" required>
            @error('city') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
    </div>
    </div>
        </div>
    @endif

    {{-- Step 3 --}}
    @if ($step === 2)
        <div>
            <label>Account Type</label>
            <select wire:model.defer="account_type" class="border rounded w-full mb-4">
                <option value="">Select</option>
                <option value="jazzcash">JazzCash</option>
                <option value="easypaisa">EasyPaisa</option>
                <option value="bank">Bank</option>
            </select>
            @error('account_type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

            <label>Account Number</label>
            <input type="text" wire:model.defer="account_number" class="border rounded w-full mb-4" />
            @error('account_number') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
    @endif

    {{-- Navigation --}}
    <div class="mt-4 flex justify-between">
        @if ($step > 0)
            <button wire:click="prevStep" class="bg-gray-400 text-white px-4 py-2 rounded mt-2 mb-3">Back</button>
        @endif

        @if ($step < 2)
            <button wire:click="nextStep" class="bg-yellow-500 text-white px-4 py-2 rounded">Next</button>
        @else
            <button wire:click="submit" class="bg-green-600 text-white px-4 py-2 rounded">Submit</button>
        @endif
    </div>
    </form>
    {{-- Flash Message --}}
    @if (session()->has('message'))
        <div class="mt-4 text-red-600 font-semibold">
            {{ session('message') }}
        </div>
    @endif

</div> {{-- END OF WRAPPER --}}
