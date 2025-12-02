<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Livewire\Component;

class Register extends Component
{
    public $name = '';
    public $email = '';
    public $password = '';
    
    public $password_confirmation = ''; 

    protected $rules = [
        'name'     => ['required', 'min:3'],
        'email'    => ['required', 'email', 'unique:users,email'],
        'password' => ['required', 'min:8', 'confirmed'], 
    ];

    public function register()
    {
 
        $this->validate();

  
        $user = User::create([
            'name'     => $this->name,
            'email'    => $this->email,
            'password' => Hash::make($this->password),
            'role'     => 'user', 
        ]);

   
        event(new Registered($user));

        // 
        return redirect()->route('login')
            ->with('status', 'Registrasi berhasil! Silakan login.');
    }

    public function render()
    {
        return view('livewire.auth.register')->extends('layouts.auth');
    }
}