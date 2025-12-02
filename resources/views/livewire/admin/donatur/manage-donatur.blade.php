@section('title', 'Manajemen Donatur')

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Data Donatur</h2>
            <p class="text-muted">Kelola dan pantau pengguna yang terdaftar di aplikasi.</p>
        </div>
    </div>

    <div class="card shadow border-0">
        <div class="card-header bg-white py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0">List Pengguna Terdaftar</h5>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
                        <input wire:model.live.debounce.300ms="search" type="text" class="form-control border-start-0" placeholder="Cari nama atau email donatur...">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4">Profil</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Bergabung Sejak</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donaturs as $donatur)
                        <tr>
                            <td class="px-4">
                                <div class="avatar avatar-lg">
                                    @if($donatur->avatar)
                                        <img src="{{ asset('storage/' . $donatur->avatar) }}" 
                                             alt="{{ $donatur->name }}" 
                                             class="rounded-circle"
                                             style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($donatur->name) }}&color=7F9CF5&background=EBF4FF" 
                                             alt="{{ $donatur->name }}" 
                                             class="rounded-circle"
                                             style="width: 50px; height: 50px;">
                                    @endif
                                </div>
                            </td>
                            <td class="fw-bold">{{ $donatur->name }}</td>
                            <td>{{ $donatur->email }}</td>
                            <td>{{ $donatur->created_at->format('d M Y') }}</td>
                            <td>
                                <span class="badge bg-success">Aktif</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <img src="{{ asset('mazer/assets/compiled/svg/no-data.svg') }}" alt="Kosong" style="height: 100px; opacity: 0.5;">
                                <p class="text-muted mt-3">Belum ada donatur yang terdaftar.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white">
            {{ $donaturs->links() }}
        </div>
    </div>
</div>