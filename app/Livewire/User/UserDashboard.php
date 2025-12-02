<?php

namespace App\Livewire\User;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Donation;
use Livewire\Attributes\Layout;


class UserDashboard extends Component
{
    public $totalDonasi;
    public $jumlahTransaksi;
    public $campaignDidukung;
    public $donasiPending;
    public $riwayatTerbaru;

    public function mount()
    {
        $userId = Auth::id();

        //  total donasi 
        $this->totalDonasi = Donation::where('user_id', $userId)
                                     ->where('status', 'CONFIRMED') 
                                     ->sum('amount');

        // Jumlah Donasi 
        $this->jumlahTransaksi = Donation::where('user_id', $userId)
                                         ->whereIn('status', ['CONFIRMED', 'PENDING'])
                                         ->count();

        // 'CONFIRMED'
        $this->campaignDidukung = Donation::where('user_id', $userId)
                                          ->where('status', 'CONFIRMED')
                                          ->distinct('campaign_id')
                                          ->count('campaign_id');

        // Cek donasi PENDING
        $this->donasiPending = Donation::with('campaign')
                                       ->where('user_id', $userId)
                                       ->where('status', 'PENDING')
                                       ->latest()
                                       ->first();

        // Riwayat Terakhir
        $this->riwayatTerbaru = Donation::with('campaign')
                                        ->where('user_id', $userId)
                                        ->latest()
                                        ->take(5)
                                        ->get();
    }

    public function render()
    {
        return view('livewire.user.user-dashboard')
            ->extends('layouts.app'); 
    }
}