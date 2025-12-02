<?php

namespace App\Livewire\Profile;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\WithFileUploads;

class UpdateProfile extends Component
{
    use WithFileUploads;

    // Info Profil
    public $name;
    public $email;
    public $photo;

    // Ubah Password
    public $password;
    public $password_confirmation;

    public function mount()
    {
        $this->loadProfileData();
    }
    
    public function loadProfileData()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
    }


    // MODAL
    public function openProfileModal()
    {
        $this->resetErrorBag();
        $this->loadProfileData();
        $this->dispatch('show-profile-modal');
    }

    public function closeProfileModal()
    {
        $this->resetErrorBag();
        $this->reset('photo');
        $this->dispatch('hide-profile-modal');
    }

    public function openPasswordModal()
    {
        $this->resetErrorBag();
        $this->reset(['password', 'password_confirmation']);
        $this->dispatch('show-password-modal');
    }

    public function closePasswordModal()
    {
        $this->resetErrorBag();
        $this->dispatch('hide-password-modal');
    }

    public function updateProfileInformation()
    {
        $user = Auth::user();

        $this->validate([
            'name' => 'required|string|min:3',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($user->user_id, 'user_id'),
            ],
            'photo' => 'nullable|image|max:2048',
        ]);

        $dataToUpdate = [
            'name' => $this->name,
            'email' => $this->email,
        ];

        if ($this->photo) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $this->photo->store('avatars', 'public');
            $dataToUpdate['avatar'] = $path;
        }

        //  Update Database
        $user->update($dataToUpdate);


        // sesi auth 
        Auth::setUser($user);

        // Reset Input & Beri Pesan
        $this->reset('photo');
        session()->flash('success_profile', 'Informasi profil berhasil diperbarui.');
        
        $this->closeProfileModal();
        $this->dispatch('profile-updated');
    }

    public function updatePassword()
    {
        $this->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();
        $user->update([
            'password' => Hash::make($this->password),
        ]);

        session()->flash('success_password', 'Password berhasil diubah.');
        $this->closePasswordModal();
    }

    public function render()
    {
        return view('livewire.profile.update-profile')
            ->extends('layouts.app');
    }
}