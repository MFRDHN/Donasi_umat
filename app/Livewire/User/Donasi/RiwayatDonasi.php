<?php

namespace App\Livewire\User\Donasi;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Donation;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;


class RiwayatDonasi extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public function render()
    {

        $donations = Donation::with('campaign') 
                        ->where('user_id', Auth::id())
                        ->latest('created_at') 
                        ->paginate(10);

        return view('livewire.user.donasi.riwayat-donasi', [
            'donations' => $donations
        ])->extends('layouts.app');
    }
}