@section('title', 'Riwayat Donasi')

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Riwayat Donasi Saya</h3>
                <p class="text-subtitle text-muted">Pantau status dan riwayat kebaikan Anda.</p>
            </div>
        </div>
    </div>

    <div class="page-content">
        <section class="section">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h4 class="card-title">Daftar Transaksi</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-lg">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Campaign</th>
                                    <th>Nominal</th>
                                    <th>Metode</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($donations as $donasi)
                                <tr>
                                    <td class="text-nowrap">
                                        {{ $donasi->created_at->format('d M Y') }} <br>
                                        <small class="text-muted">{{ $donasi->created_at->format('H:i') }} WIB</small>
                                    </td>
                                    <td>
                                        <span class="fw-bold d-block">{{ Str::limit($donasi->campaign->title ?? 'Donasi Umum', 40) }}</span>
                                        @if($donasi->campaign)
                                            <a href="{{ route('user.donasi.campaign.form', $donasi->campaign->campaign_id) }}" class="small text-primary text-decoration-none">Donasi Lagi</a>
                                        @endif
                                    </td>
                                    <td class="fw-bold text-success">
                                        Rp {{ number_format($donasi->amount, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <span class="small text-muted">{{ $donasi->bank_name }}</span>
                                    </td>
                                    <td>
                                        @if($donasi->status == 'CONFIRMED')
                                            <span class="badge bg-success">Berhasil</span>
                                        @elseif($donasi->status == 'PENDING')
                                            <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                        @elseif($donasi->status == 'FAILED')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @else
                                            <span class="badge bg-secondary">Dibatalkan</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <img src="{{ asset('mazer/assets/compiled/svg/no-data.svg') }}" alt="Kosong" style="height: 100px; opacity: 0.5;">
                                        <p class="text-muted mt-3">Belum ada riwayat donasi.</p>
                                        <a href="{{ route('user.donasi') }}" class="btn btn-primary">Mulai Berdonasi</a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $donations->links() }}
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>