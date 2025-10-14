<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    #[Validate('required|email')]
    public $email = '';

    #[Validate('required')]
    public $password = '';
    public bool $remember = false;

    public function login() {
        // validate properties using livewire attirbute rules
        $this->validate();

        $credentials = [
            'email' => $this->email,
            'password' => $this->password,
        ];

        if (Auth::attempt($credentials, $this->remember) === true) {
            // regenerate session to prevent fixation
            request()->session()->regenerate();

            // redirect to /admin
            return redirect()->intended('/admin');
        }

        $this->addError('email', 'Email atau password salah!');
    }
    public function render()
    {
        return view('livewire.login');
    }
}
