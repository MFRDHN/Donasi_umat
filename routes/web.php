<?php

use Illuminate\Support\Facades\Route;

// --- CONTROLLERS ---
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LogoutController;

// --- LIVEWIRE COMPONENTS ---
// Auth
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\Passwords\Confirm;
use App\Livewire\Auth\Passwords\Email;
use App\Livewire\Auth\Passwords\Reset;
use App\Livewire\Auth\Verify;

// Admin
use App\Livewire\Admin\AdminDashboard;
use App\Livewire\Admin\Category\ManageCategory;
use App\Livewire\Admin\Campaign\ManageCampaign;
use App\Livewire\Admin\Donasi\Laporan;
use App\Livewire\Admin\Donatur\ManageDonatur;
use App\Livewire\Admin\Log\ActivityList;
use App\Livewire\Admin\Report\DonationReport;

// User & Profile
use App\Livewire\Profile\UpdateProfile;
use App\Livewire\User\UserDashboard;
use App\Livewire\User\MyFavorites;
use App\Livewire\User\Donasi\PilihCampaign;
use App\Livewire\User\Donasi\DonationForm; 
use App\Livewire\User\Donasi\RiwayatDonasi;



// RUTE PUBLIK & LANDING PAGE


Route::get('/', function () {
    return view('landingpage');
})->name('home');



// RUTE AUTH (UNTUK TAMU / GUEST)
Route::middleware('guest')->group(function () {
    Route::get('login', Login::class)->name('login');
    Route::get('register', Register::class)->name('register');
});

Route::get('password/reset', Email::class)->name('password.request');
Route::get('password/reset/{token}', Reset::class)->name('password.reset');



// RUTE AUTH (UNTUK YANG SUDAH LOGIN)
Route::middleware('auth')->group(function () {
    Route::get('email/verify', Verify::class)->name('verification.notice');
    Route::get('password/confirm', Confirm::class)->name('password.confirm');
    Route::get('email/verify/{id}/{hash}', EmailVerificationController::class)->name('verification.verify');
    Route::post('logout', LogoutController::class)->name('logout');
});



//  AREA KHUSUS ADMIN 
Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'admin']], function () {

    Route::get('/dashboard', AdminDashboard::class)->name('admin.dashboard');
    Route::get('/categories', ManageCategory::class)->name('admin.categories');
    Route::get('/campaigns', ManageCampaign::class)->name('admin.campaigns');
    Route::get('/profile', UpdateProfile::class)->name('admin.profile');
    Route::get('/donasi/laporans', Laporan::class)->name('admin.donasi.laporans');
    Route::get('/donatur/manages', ManageDonatur::class)->name('admin.donatur.manages');
    Route::get('/log-aktivitas', ActivityList::class)->name('admin.log');
    Route::get('/laporan/pdf', DonationReport::class)->name('admin.report.index');

});



//  AREA KHUSUS USER (DONATUR) 

Route::group(['prefix' => 'user', 'middleware' => ['auth']], function () {

    // Dashboard & Profil
    Route::get('/dashboard', UserDashboard::class)->name('user.dashboard');
    Route::get('/profile', UpdateProfile::class)->name('user.profile');
    Route::get('/favorites', MyFavorites::class)->name('user.favorites');
    Route::get('/riwayat', RiwayatDonasi::class)->name('user.riwayat');
    
    // Halaman "Etalase" (Daftar Campaign)
    Route::get('/donasi', PilihCampaign::class)->name('user.donasi');
    
    // ⭐️ TAMBAHAN: Formulir Donasi (Hanya User Login)
    // 1. Donasi Umum
    Route::get('/donasi/form/{campaignId}', DonationForm::class)
    ->where('campaignId', '[0-9]+') 
    ->name('user.donasi.campaign.form');

});

Route::get('/debug-saldo', function () {
    
    echo "<h1>🔍 LAPORAN DETEKSI SALDO</h1>";
    echo "<hr>";

    // 1. Cek Apakah ada Donasi yang Sukses?
    $donasiSukses = \App\Models\Donation::where('status', 'CONFIRMED')->get();
    echo "<h3>1. Data Donasi (Status: CONFIRMED)</h3>";
    if ($donasiSukses->count() == 0) {
        echo "<p style='color:red'>❌ TIDAK ADA donasi yang berstatus CONFIRMED. Admin belum klik 'Terima'?</p>";
    } else {
        echo "<ul>";
        foreach ($donasiSukses as $d) {
            echo "<li>ID: {$d->donation_id} | Jumlah: Rp " . number_format($d->amount) . " | <strong>Campaign ID: " . ($d->campaign_id ?? '<span style="color:red">NULL (Donasi Umum)</span>') . "</strong></li>";
        }
        echo "</ul>";
    }

    echo "<hr>";

    // 2. Cek Saldo Campaign & Paksa Hitung Ulang
    echo "<h3>2. Cek Saldo Campaign (Hitung Ulang Otomatis)</h3>";
    $campaigns = \App\Models\Campaign::all();
    
    echo "<table border='1' cellpadding='5' style='border-collapse:collapse; width:100%'>";
    echo "<tr><th>ID</th><th>Nama Campaign</th><th>Saldo Lama (DB)</th><th>Saldo Seharusnya (Hitungan)</th><th>Status</th></tr>";

    foreach ($campaigns as $c) {
        // Hitung manual dari tabel donasi
        $hitungManual = \App\Models\Donation::where('campaign_id', $c->campaign_id)
                            ->where('status', 'CONFIRMED')
                            ->sum('amount');
        
        // Bandingkan
        $status = ($c->collected_amount == $hitungManual) ? "<span style='color:green'>OK</span>" : "<span style='color:red'>FIXED (Diperbaiki)</span>";
        
        // UPDATE PAKSA KE DATABASE
        $c->collected_amount = $hitungManual;
        $c->save();

        echo "<tr>";
        echo "<td>{$c->campaign_id}</td>";
        echo "<td>{$c->title}</td>";
        echo "<td>Rp " . number_format($c->getOriginal('collected_amount')) . "</td>";
        echo "<td><strong>Rp " . number_format($hitungManual) . "</strong></td>";
        echo "<td>{$status}</td>";
        echo "</tr>";
    }
    echo "</table>";

    echo "<br><hr><h3> SELESAI. Saldo sudah dipaksa update. Silakan cek Landing Page.</h3>";
}); 