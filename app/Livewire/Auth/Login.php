<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    /** @var string */
    public $email = '';

    /** @var string */
    public $password = '';

    /** @var bool */
    public $remember = false;

    protected $rules = [
        'email' => ['required', 'email'],
        'password' => ['required'],
    ];

    public function authenticate()
    {
        $this->validate();

        if (!Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            $this->addError('email', trans('auth.failed'));

            return;
        }

        $user = Auth::user();

        if ($user->role == 'admin') {
        
        // untuk 'admin'
        return redirect()->intended(route('admin.dashboard')); 
    
    } else {
        
        // untuk 'user' 
        return redirect()->intended(route('user.dashboard'));
    }
    }

    public function render()
    {
        return view('livewire.auth.login')->extends('layouts.auth');
    }
}
