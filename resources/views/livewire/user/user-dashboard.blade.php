@section('title', 'Dashboard Donatur')

<div wire:poll.5s> 
    
    <div class="page-heading">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Halo, {{ Auth::user()->name }}! 👋</h3>
                <p class="text-subtitle text-muted">Selamat datang kembali di area kebaikan.</p>
            </div>
        </div>
    </div>

    <div class="page-content">
        
        <!-- Alert Pending -->
        @if($donasiPending)
        <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-clock-history fs-4 me-3"></i>
                <div>
                    <h6 class="alert-heading mb-1">Sedang Diverifikasi</h6>
                    <p class="mb-0">
                        Donasi sebesar <strong>Rp {{ number_format($donasiPending->amount, 0, ',', '.') }}</strong> 
                        sedang diperiksa oleh admin. Harap tunggu sebentar.
                    </p>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <section class="row">
            
            <!-- BARIS STATISTIK -->
            <div class="col-12">
                <div class="row">
                    <!--  Total Donasi -->
                    <div class="col-6 col-lg-4 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                        <div class="stats-icon purple mb-2"><i class="iconly-boldWallet"></i></div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">Total Donasi</h6>
                                        <h6 class="font-extrabold mb-0">Rp {{ number_format($totalDonasi, 0, ',', '.') }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!--  Transaksi -->
                    <div class="col-6 col-lg-4 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                        <div class="stats-icon blue mb-2"><i class="iconly-boldPaper"></i></div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">Transaksi</h6>
                                        <h6 class="font-extrabold mb-0">{{ $jumlahTransaksi }} Kali</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Campaign -->
                    <div class="col-6 col-lg-4 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                        <div class="stats-icon green mb-2"><i class="iconly-boldHeart"></i></div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold">Campaign Didukung</h6>
                                        <h6 class="font-extrabold mb-0">{{ $campaignDidukung }} Program</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABEL RIWAYAT TERAKHIR -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Riwayat Donasi Terbaru</h4>
                        <a href="{{ route('user.donasi') }}" class="btn btn-sm btn-primary">Donasi Lagi</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-lg">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Campaign</th>
                                        <th>Nominal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($riwayatTerbaru as $donasi)
                                    <tr>
                                        <td class="text-nowrap">{{ $donasi->created_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="fw-bold">{{ Str::limit($donasi->campaign->title ?? 'Donasi Umum', 40) }}</div>
                                        </td>
                                        <td class="fw-bold">Rp {{ number_format($donasi->amount, 0, ',', '.') }}</td>
                                        <td>
                                            @if($donasi->status === 'CONFIRMED')
                                                <span class="badge bg-success">Berhasil</span>
                                            @elseif($donasi->status === 'PENDING')
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            @elseif($donasi->status === 'FAILED')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @elseif($donasi->status === 'CANCELLED')
                                                <span class="badge bg-secondary">Dibatalkan</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $donasi->status }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <p>Belum ada riwayat donasi.</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </section>
    </div>
</div>