@section('title', 'Laporan')

<div class="container-fluid">
    
    <!-- HEADER: JUDUL & TOMBOL LAPORAN -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Verifikasi Donasi</h3>
            <p class="text-muted mb-0">Kelola dan verifikasi bukti transfer masuk.</p>
        </div>
        <a href="{{ route('admin.report.index') }}" class="btn btn-primary" wire:navigate>
            <i class="bi bi-printer-fill me-2"></i> Cetak Laporan
        </a>
    </div>

    <!-- Notifikasi Sukses/Error -->
    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filter Status -->
    <div class="mb-4 d-flex justify-content-start align-items-center">
        <div class="btn-group shadow-sm" role="group">
            @foreach($statuses as $value => $label)
                <button 
                    type="button" 
                    class="btn @if($statusFilter === $value) btn-primary @else btn-outline-primary @endif"
                    wire:click="$set('statusFilter', '{{ $value }}')">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Tabel Donasi -->
    <div class="card shadow border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>ID</th>
                            <th>Donatur</th>
                            <th>Jumlah</th>
                            <th>Campaign</th>
                            <th>Bank Tujuan</th>
                            <th>Waktu Kirim</th>
                            <th>Status</th>
                            <th style="width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($donations as $donation)
                            <tr>
                                <td class="fw-bold text-muted">#{{ $donation->donation_id }}</td>
                                <td>
                                    <strong>{{ $donation->donor_name }}</strong><br>
                                    <small class="text-secondary">
                                        {{ $donation->email ?? $donation->user->email ?? '-' }}</small>
                                </td>
                                <td class="text-success fw-bold">
                                    Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ Str::limit($donation->campaign->title ?? 'Umum', 20) }}</span>
                                </td>
                                <td>{{ Str::before($donation->bank_name, ' -') }}</td>
                                <td>{{ $donation->created_at->diffForHumans() }}</td>
                                <td>
                                    @php
                                        $badgeClass = match($donation->status) {
                                            'CONFIRMED' => 'bg-success',
                                            'FAILED' => 'bg-danger',
                                            'CANCELLED' => 'bg-secondary',
                                            default => 'bg-warning text-dark',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">
                                        {{ $donation->status }}
                                    </span>
                                </td>
                                <td>
                                    <!-- Tombol Lihat Bukti -->
                                    @if($donation->proof_image)
                                    <a href="{{ asset('storage/' . $donation->proof_image) }}" target="_blank" 
                                    class="btn btn-sm btn-info text-white me-2" title="Lihat Bukti">
                                        <i class="bi bi-image"></i>
                                    </a>
                                    @endif

                                    <!-- Tombol Aksi -->
                                    @if ($donation->status === 'PENDING')
                                        <button 
                                            class="btn btn-success btn-sm me-1" 
                                            wire:click="updateStatus({{ $donation->donation_id }}, 'CONFIRMED')"
                                            wire:confirm="Konfirmasi terima dana 
                                            Rp {{ number_format($donation->amount) }}? Saldo campaign akan bertambah.">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                        <button 
                                            class="btn btn-danger btn-sm" 
                                            wire:click="updateStatus({{ $donation->donation_id }}, 'FAILED')"
                                            wire:confirm="Tolak donasi ini?">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    @else
                                        <button class="btn btn-sm btn-light border" disabled>
                                            <i class="bi bi-check-all"></i> Selesai</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1"></i>
                                    <p class="mt-2">Tidak ada data donasi pada status ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0">
            {{ $donations->links() }}
        </div>
    </div>
</div>