@section('title', 'Manajemen Campaign')

<div>
    <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>Manajemen Campaign</h3>
            <p class="text-subtitle text-muted">Kelola campaign donasi Anda.</p>
        </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Kategori</li>
                    </ol>
                </nav>
            </div>
    </div>

    <div class="page-content">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h4 class="card-title">Daftar Campaign Donasi</h4>
                <button wire:click="showModal" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Buat Campaign
                </button>
            </div>

            @if (session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show mx-4">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Cover</th>
                                <th>Judul & Kategori</th>
                                <th>Target / Terkumpul</th>
                                <th>Periode</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($campaigns as $campaign)
                            <tr>
                                <td>
                                    @if($campaign->thumbnail)
                                        <img src="{{ asset('storage/'.$campaign->thumbnail) }}" 
                                             alt="Cover" class="rounded" 
                                             style="width: 60px; height: 60px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center 
                                        justify-content-center text-muted" 
                                             style="width: 60px; height: 60px;">No IMG</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold">
                                        {{ Str::limit($campaign->title, 30) }}</div>
                                    <small class="text-muted">
                                        {{ $campaign->category->name ?? 'Tanpa Kategori' }}</small>
                                </td>
                                <td>
                                    <div class="text-nowrap">
                                        T: Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</div>
                                    <div class="text-nowrap text-success small">
                                        C: Rp {{ number_format($campaign->collected_amount, 0, ',', '.') }}</div>
                                </td>
                                <td>
                                    <small>
                                        {{ $campaign->start_date->format('d M Y') }} <br>
                                        s/d <br>
                                        {{ $campaign->end_date->format('d M Y') }}
                                    </small>
                                </td>
                                <td>
                                    @if($campaign->status == 'active')
                                        <span class="badge bg-success">Aktif</span>
                                    @elseif($campaign->status == 'finished')
                                        <span class="badge bg-secondary">Selesai</span>
                                    @else
                                        <span class="badge bg-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <button wire:click="edit({{ $campaign->campaign_id }})" 
                                            class="btn btn-sm btn-warning mb-1">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button wire:click="delete({{ $campaign->campaign_id }})" 
                                            onclick="return confirm('Hapus campaign ini?') 
                                            || event.stopImmediatePropagation()"
                                            class="btn btn-sm btn-danger mb-1">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada data campaign.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $campaigns->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL FORM CAMPAIGN -->
    <div class="modal fade" id="campaignModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-lg"> <!-- Modal Besar (modal-lg) -->
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $isEditMode ? 'Edit Campaign' : 'Buat Campaign Baru' }}</h5>
                    <button type="button" class="btn-close" wire:click="closeModal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="{{ $isEditMode ? 'update' : 'store' }}">
                    <div class="modal-body">
                        
                        <div class="row">
                            <!-- Kolom Kiri -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Judul Campaign <span class="text-danger">*</span></label>
                                    <input type="text" wire:model.defer="title" 
                                        class="form-control @error('title') is-invalid @enderror">
                                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select wire:model.defer="category_id" 
                                        class="form-select @error('category_id') is-invalid @enderror">
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->category_id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Target Donasi (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" wire:model.defer="target_amount" 
                                        class="form-control @error('target_amount') is-invalid @enderror">
                                    @error('target_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <!-- Kolom Kanan -->
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-6 mb-3">
                                        <label class="form-label">Tgl Mulai</label>
                                        <input type="date" wire:model.defer="start_date" 
                                            class="form-control @error('start_date') is-invalid @enderror">
                                        @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label class="form-label">Tgl Selesai</label>
                                        <input type="date" wire:model.defer="end_date" 
                                            class="form-control @error('end_date') is-invalid @enderror">
                                        @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select wire:model.defer="status" class="form-select">
                                        <option value="active">Aktif (Bisa donasi)</option>
                                        <option value="inactive">Nonaktif (Draft)</option>
                                        <option value="finished">Selesai (Tutup)</option>
                                    </select>
                                </div>
                                
                                <!-- INPUT FILE GAMBAR -->
                                <div class="mb-3">
                                    <label class="form-label">Gambar Cover (Thumbnail)</label>
                                    <input type="file" wire:model="thumbnail" 
                                        class="form-control @error('thumbnail') is-invalid @enderror">
                                    @error('thumbnail') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    
                                    <!-- Preview Gambar -->
                                    <div class="mt-2">
                                        @if ($thumbnail)
                                            <!-- Preview gambar yang baru dipilih -->
                                            <img src="{{ $thumbnail->temporaryUrl() }}" 
                                                class="img-thumbnail" style="height: 100px">
                                        @elseif ($old_thumbnail)
                                            <!-- Preview gambar lama saat edit -->
                                            <img src="{{ asset('storage/'.$old_thumbnail) }}" 
                                                class="img-thumbnail" style="height: 100px">
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Deskripsi Full Width -->
                            <div class="col-12 mb-3">
                                <label class="form-label">Deskripsi Lengkap <span class="text-danger">*</span></label>
                                <textarea wire:model.defer="description" class="form-control @error('description') is-invalid @enderror" rows="4"></textarea>
                                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeModal">Batal</button>
                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                            <span wire:loading.remove>Simpan Campaign</span>
                            <span wire:loading>Memproses Upload...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script Modal -->
    <script>
        document.addEventListener('livewire:init', () => {
            
            //  Buka Modal
            Livewire.on('show-modal', () => { 
                const modalEl = document.getElementById('campaignModal');               
                const myModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                
                myModal.show();
            });

            // Tutup Modal
            Livewire.on('hide-modal', () => {
                const modalEl = document.getElementById('campaignModal');
                const myModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                
                myModal.hide();
            });
        });
    </script>
</div>