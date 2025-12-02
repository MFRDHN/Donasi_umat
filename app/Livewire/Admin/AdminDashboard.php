<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Campaign;
use App\Models\User;
use App\Models\Donation;
use App\Models\Category;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\DB;


class AdminDashboard extends Component
{
    // Properti Statistik Utama
    public $totalCampaignsAktif;
    public $totalDonatur;
    public $totalDanaTerkumpul;
    public $totalDonasiPending;
    
    public $recentDonations; 

    // Properti untuk Grafik
    public $chartDonasiBulan = []; 
    public $chartDonasiData = [];  
    public $chartKategoriLabel = [];
    public $chartKategoriData = [];

    public function mount()
    {
        $this->loadStats();
        $this->loadCharts();
    }

    public function loadStats()
    {
        $this->totalCampaignsAktif = Campaign::where('status', 'active')->count();
        $this->totalDonatur = User::where('role', 'user')->count();
        $this->totalDanaTerkumpul = Donation::where('status', 'CONFIRMED')->sum('amount');
        $this->totalDonasiPending = Donation::where('status', 'PENDING')->count();

        $this->recentDonations = Donation::with('user')
                                         ->where('status', 'PENDING')
                                         ->latest()
                                         ->take(5)
                                         ->get();
    }

    public function loadCharts()
    {
        // GRAFIK DONASI 
        $donasiPerBulan = Donation::where('status', 'CONFIRMED')
            ->whereYear('created_at', date('Y'))
            ->selectRaw('MONTH(created_at) as bulan, SUM(amount) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();

        for ($i = 1; $i <= 12; $i++) {
            $this->chartDonasiBulan[] = date('M', mktime(0, 0, 0, $i, 1)); 
            $this->chartDonasiData[] = $donasiPerBulan[$i] ?? 0; 
        }

        // GRAFIK KATEGORI 
        $kategoriData = Category::withCount('campaigns')
            ->orderByDesc('campaigns_count')
            ->take(5)
            ->get();

        foreach ($kategoriData as $cat) {
            $this->chartKategoriLabel[] = $cat->name;
            $this->chartKategoriData[] = $cat->campaigns_count;
        }
    }

    public function render()
    {
        return view('livewire.admin.dashboard')
        ->extends('layouts.app'); 
    }
}