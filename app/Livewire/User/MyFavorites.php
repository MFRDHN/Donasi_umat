<?php

namespace App\Livewire\User;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

class MyFavorites extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    // ⭐️ BARU: Kita tambahkan properti ini agar bisa
    // 'mendengar' event 'unfollow' dari component anak (jika ada)
    // atau untuk refresh
    protected $listeners = ['refreshFavorites' => '$refresh'];

    public function render()
    {
        // ⭐️ INI ADALAH LOGIKA INTINYA ⭐️
        // Kita panggil relasi 'followedCampaigns()' yang sudah kita buat
        // Dia akan mengambil HANYA campaign yang di-follow oleh user ini.
        $campaigns = Auth::user()
                        ->followedCampaigns()
                        ->with('category') // Ambil juga kategori-nya
                        ->where('status', 'active') // Hanya tampilkan yang masih aktif
                        ->latest()
                        ->paginate(8);

        return view('livewire.user.my-favorites', [
            'campaigns' => $campaigns
        ])
        ->extends('layouts.app');
    }
}