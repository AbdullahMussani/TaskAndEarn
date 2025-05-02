<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use DB;
class ProfileStepper extends Component

{
   
   
    use WithFileUploads;
    public function render()
    {
        $countries  = DB::table('countries')->get();
        return view('livewire.profile-stepper',get_defined_vars());
    }
   

    public $step = 0;

    // Step 1: Personal Info
    public $name, $email,$username,$phone_number;

    // Step 2: KYC
    public $full_name,$whatsapp, $identity_type,$identity_number,$identity_front_side,$identity_back_side,$country,$city;

    // Step 3: Account
    public $withdrawal_method, $account_number;

    public function nextStep()
    {
      
        $this->validateStep();
        $this->step++;
    }

    public function prevStep()
    {
        $this->step--;
    }

    public function validateStep()
    {
        if ($this->step === 0) {
            $this->validate([
                'name' => 'required|string',
                'email' => 'required|email',
                'phone_number' => 'required|string',
            ]);
        } elseif ($this->step === 1) {
          
            $this->validate([
                'full_name' => 'required|string|max:255',
                'whatsapp' => 'required|numeric',
                'identity_type' => 'required|string',
                'identity_number' => 'required|numeric',
               'identity_front_side' => 'required|image|max:2048',
                'identity_back_side' => 'required|image|max:2048',
                'country' => 'required|string',
                'city' => 'required|string',
            ]);
        } elseif ($this->step === 2) {
            $this->validate([
                'withdrawal_method' => 'required',
                'account_number' => 'required',
            ]);
        }
    }

    public function submit()
    {
        $this->validateStep();

        // Save data to DB...

        session()->flash('message', 'Profile completed successfully!');
        return redirect()->route('dashboard');
    }

    public function goToStep($index)
{
    $this->step = $index;
}

public function mount()
{
    $this->name = Auth::user()->name ?? '';
    $this->email = Auth::user()->email ?? '';
    $this->username = Auth::user()->username ?? '';
    $this->phone_number = Auth::user()->phone_number ?? '';

}

}
