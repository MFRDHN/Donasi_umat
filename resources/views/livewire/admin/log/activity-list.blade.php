<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Log Aktivitas</h3>
                <p class="text-subtitle text-muted">Rekam jejak aktivitas sistem.</p>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h4>Riwayat Terbaru</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Pelaku</th>
                                <th>Aksi</th>
                                <th>Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                            <tr>
                                <td style="min-width: 150px;">
                                    <span class="badge bg-light-secondary text-secondary">
                                        {{ $log->created_at->format('d M Y, H:i') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-2">
                                            @if($log->user && $log->user->avatar)
                                                <img src="{{ asset('storage/'.$log->user->avatar) }}">
                                            @else
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($log->user->name ?? 'System') }}&background=random">
                                            @endif
                                        </div>
                                        <span class="font-bold small">{{ $log->user->name ?? 'System' }}</span>
                                    </div>
                                </td>
                                <td><span class="fw-bold text-primary">{{ $log->action }}</span></td>
                                <td class="small">{{ Str::limit($log->description, 50) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">Belum ada aktivitas.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $logs->links() }}</div>
            </div>
        </div>
    </section>
</div>