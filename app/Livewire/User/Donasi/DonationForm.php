<?php

namespace App\Livewire\User\Donasi;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Donation;
use App\Models\Campaign;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class DonationForm extends Component
{
    use WithFileUploads;

    // Data Campaign
    public $campaignId = null;
    public $campaignTitle = 'Donasi Umum';

    // Data Form
    public $amount;
    public $donorName;
    public $email;
    public $bankName;
    public $senderAccountNumber; 
    public $proofImage;          
    public $notes;

    // Daftar Bank Tujuan
    public $banks = [
        'BCA - 1234567890 (A.N. Yayasan Umat)',
        'Mandiri - 0987654321 (A.N. Yayasan Umat)',
        'BRI - 1122334455 (A.N. Yayasan Umat)',
    ];

    protected function rules()
    {
        return [
            'amount' => 'required|numeric|min:10000',
            'donorName' => 'required|string|max:255',
            'bankName' => ['required', 'string', Rule::in($this->banks)],
            'senderAccountNumber' => 'required|string|min:5|max:50',
            'proofImage' => 'required|image|max:2048',
            'notes' => 'nullable|string|max:500',
        ];
    }

        public function mount($campaignId = null)
    {
        // Tangkap ID dari URL
        $this->campaignId = $campaignId;

        // Logika Pengisian Data
        if ($this->campaignId) {
            $campaign = Campaign::find($this->campaignId);
            
            if ($campaign) {
                $this->campaignTitle = $campaign->title;
            } else {

                dd("ERROR: Campaign dengan ID " . $this->campaignId . " tidak ditemukan di Database!");
            }
        } else {
            // Kalau ID-nya NULL (User masuk lewat link donasi umum)
            // dd("PERINGATAN: Anda masuk lewat link Donasi Umum (Tanpa ID). Ini akan jadi NULL.");
            // (Uncomment baris di atas jika ingin cek apakah ID masuk atau tidak)
        }

        if (Auth::check()) {
            $this->donorName = Auth::user()->name;
            $this->email = Auth::user()->email;
        }
    }

    public function saveDonation()
    {
        // Validasi 
        $this->validate();
        
        // Upload Gambar
        $imagePath = $this->proofImage->store('donation_proofs', 'public');
        
        $adminNotes = "NOMOR REKENING PENGIRIM: " . $this->senderAccountNumber;
        if ($this->notes) {
            $adminNotes .= " | Pesan: " . $this->notes;
        }

        // Simpan Database
        Donation::create([
                'user_id' => Auth::id(),
                'campaign_id' => $this->campaignId,
                'amount' => $this->amount,
                'donor_name' => $this->donorName,
                'email' => $this->email,
                'bank_name' => $this->bankName,
                'proof_image' => $imagePath,
                'sender_account' => $this->senderAccountNumber, 
                'notes' => $adminNotes, 
                'payment_method' => 'Transfer Manual',
                'status' => 'PENDING',
            ]);

        // Sukses
        $this->reset(['amount', 'bankName', 'senderAccountNumber', 'proofImage', 'notes']);
        session()->flash('message', 'BERHASIL MASUK!');
    }

    public function render()
    {
        return view('livewire.user.donasi.donation-form')
            ->extends('layouts.app')  
            ->section('content');
    }
}