<?php

namespace App\Livewire\Admin\Donasi;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Donation;
use App\Models\Campaign;
use App\Models\ActivityLog; 
use Illuminate\Support\Facades\Auth; 
use Livewire\Attributes\Layout;


class Laporan extends Component
{
    use WithPagination;

    public $statusFilter = 'PENDING'; 
    protected $queryString = ['statusFilter'];

    public function updateStatus(int $donationId, string $newStatus)
    {
        $donation = Donation::find($donationId);

        if (!$donation) {
            session()->flash('error', 'Donasi tidak ditemukan.');
            return;
        }

        if (!in_array($newStatus, ['CONFIRMED', 'FAILED'])) {
            session()->flash('error', 'Status tidak valid.');
            return;
        }

        try {
            $oldStatus = $donation->status; 
            $donation->status = $newStatus;
            $donation->save();


            if ($donation->campaign_id) {
                $campaign = Campaign::find($donation->campaign_id);
                if ($campaign) {
                    $totalUangMasuk = Donation::where('campaign_id', $donation->campaign_id)
                                            ->where('status', 'CONFIRMED')
                                            ->sum('amount');
                    $campaign->collected_amount = $totalUangMasuk;
                    $campaign->save(); 
                }
            }


            ActivityLog::create([
                'user_id' => Auth::id(),
                'action'  => 'Verifikasi Donasi #' . $donationId,
                'description' => 'Mengubah status dari ' . $oldStatus . ' menjadi ' . $newStatus . '. Nominal: Rp ' . number_format($donation->amount),
            ]);

            // Pesan Sukses
            $message = ($newStatus === 'CONFIRMED') 
                ? 'Donasi BERHASIL diterima. Saldo Campaign bertambah & Log tercatat.' 
                : 'Donasi DITOLAK. Log tercatat.';
            
            session()->flash('message', $message);

        } catch (\Exception $e) {
            session()->flash('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $donations = Donation::with(['user', 'campaign'])
            ->where('status', $this->statusFilter)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        $statuses = [
            'PENDING' => 'Menunggu Verifikasi',
            'CONFIRMED' => 'Dikonfirmasi',
            'FAILED' => 'Ditolak',
        ];

        return view('livewire.admin.donasi.laporan', [
            'donations' => $donations,
            'statuses' => $statuses,
        ])->extends('layouts.app');
    }
}