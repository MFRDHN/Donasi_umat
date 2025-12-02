<?php

namespace App\Livewire\Admin\Report;

use Livewire\Component;
use App\Models\Donation;
use Barryvdh\DomPDF\Facade\Pdf; 
use Livewire\Attributes\Layout;
use Carbon\Carbon;


class DonationReport extends Component
{
    public $startDate;
    public $endDate;

    public function mount()
    {
        // Default: Tanggal awal bulan ini sampai hari ini
        $this->startDate = now()->startOfMonth()->format('Y-m-d');
        $this->endDate = now()->format('Y-m-d');
    }

    public function downloadPdf()
    {
        // 1. Validasi Input
        $this->validate([
            'startDate' => 'required|date',
            'endDate' => 'required|date|after_or_equal:startDate',
        ]);

        // 2. Ambil Data dari Database
        $start = Carbon::parse($this->startDate)->startOfDay();
        $end = Carbon::parse($this->endDate)->endOfDay();

        $donations = Donation::with(['user', 'campaign'])
            ->where('status', 'CONFIRMED') // Hanya yang sukses
            ->whereBetween('created_at', [$start, $end])
            ->get();

        $total = $donations->sum('amount');

        $data = [
            'donations' => $donations,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
            'total' => $total
        ];

        // 3. Generate PDF
        // Kalau library belum diinstall, baris di bawah ini akan error. 
        // Tapi codingnya sudah benar.
        $pdf = Pdf::loadView('livewire.admin.report.pdf_view', $data);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Laporan_Donasi.pdf');
    }

    public function render()
    {
        return view('livewire.admin.report.donation-report')
        ->extends('layouts.app');
    }
}