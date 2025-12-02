<?php

namespace App\Livewire\User\Donasi; // ⭐️ Namespace khusus User

use Livewire\Component;
use App\Models\Campaign;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth; // ⭐️ BARU: Import Auth

class PilihCampaign extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    // ⭐️ BARU: Properti untuk menyimpan ID campaign yang sudah di-follow
    // Ini akan jadi array, misal: [1, 5, 12]
    public $followedCampaignIds = [];

    /**
     * Method mount() berjalan sekali saat component ini dimuat.
     * Kita gunakan ini untuk mengisi daftar campaign yang sudah di-follow.
     */
    public function mount()
    {
        $this->loadFollowedCampaigns();
    }

    /**
     * ⭐️ BARU: Fungsi untuk mengambil data follow dari database
     */
    public function loadFollowedCampaigns()
    {
        // Cek dulu apakah user login
        if (Auth::check()) {
            // Ambil SEMUA ID campaign yang di-follow user ini
            // dan simpan dalam bentuk array
            $this->followedCampaignIds = Auth::user()
                                            ->followedCampaigns()
                                            
                                            // ⭐️ INI SOLUSINYA ⭐️
                                            // Kita beri tahu tabelnya (campaigns.campaign_id)
                                            ->pluck('campaigns.campaign_id') 
                                            
                                            ->toArray(); // Jadikan array
        }
    }

    /**
     * ⭐️ BARU: Fungsi untuk Follow/Unfollow (Aksi Tombol Hati)
     * Fungsi ini akan dipanggil oleh tombol di view
     */
    public function toggleFollow($campaignId)
    {
        // Cek dulu apakah user login
        if (!Auth::check()) {
            // Jika belum login, lempar ke halaman login
            return $this->redirect(route('login'), navigate: true);
        }

        // 'toggle' adalah perintah ajaib Eloquent Many-to-Many
        // Jika belum ada -> dia 'attach' (follow)
        // Jika sudah ada -> dia 'detach' (unfollow)
        Auth::user()->followedCampaigns()->toggle($campaignId);

        // Muat ulang daftar follow agar tampilan Hati-nya ter-update instan
        $this->loadFollowedCampaigns();
    }


    /**
     * Fungsi render() Anda sudah benar, tidak perlu diubah.
     * Dia tetap bertugas mengambil semua campaign untuk ditampilkan.
     */
    public function render()
    {
        $campaigns = Campaign::with('category')
                            ->where('status', 'active')
                            ->latest('campaign_id')
                            ->paginate(8); // Tampilkan 8 per halaman

        return view('livewire.user.donasi.pilih-campaign', [
            'campaigns' => $campaigns
        ])->extends('layouts.app'); 
    }
}