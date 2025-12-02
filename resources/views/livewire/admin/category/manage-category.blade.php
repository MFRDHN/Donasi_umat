@section('title', 'Manajemen Kategori')

<div>
    <!-- Header Halaman Mazer -->
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Manajemen Kategori</h3>
                    <p class="text-subtitle text-muted">Kelola kategori untuk campaign donasi Anda.</p>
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
        </div>
    </div>

    <!-- Konten Utama -->
    <div class="page-content">
        <section class="section">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Daftar Kategori</h4>
                    <!-- Tombol Tambah -->
                    <button wire:click="showModal" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Tambah Kategori
                    </button>
                </div>

                <!-- Pesan Sukses  -->
                @if (session()->has('success'))
                    <div class="alert alert-success alert-dismissible fade show mx-4" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card-body">
                    <!-- Tabel Mazer -->
                    <div class="table-responsive">
                        <table class="table table-hover table-lg">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $index => $category)
                                <tr>
                                    <!-- Nomor urut yang benar meski pindah halaman -->
                                    <td>{{ $categories->firstItem() + $index }}</td>
                                    <td class="fw-bold">{{ $category->name }}</td>
                                    <td>{{ Str::limit($category->description, 50) }}</td>
                                    <td>
                                        <!-- Tombol Edit -->
                                        <button wire:click="edit({{ $category->category_id }})" class="btn btn-sm btn-warning me-2">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <!-- Tombol Hapus  -->
                                        <button wire:click="delete({{ $category->category_id }})" 
                                                onclick="return confirm('Yakin hapus kategori ini? Campaign terkait mungkin akan bermasalah.') || event.stopImmediatePropagation()"
                                                class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                        Belum ada kategori data.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginasi -->
                    <div class="mt-4">
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- MODAL FORM -->
    <div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        {{ $isEditMode ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
                    </h5>
                    <button type="button" class="btn-close" wire:click="closeModal" aria-label="Close"></button>
                </div>
                
                <!-- Form submit memanggil store() atau update() tergantung mode -->
                <form wire:submit.prevent="{{ $isEditMode ? 'update' : 'store' }}">
                    <div class="modal-body">
                        
                        <!-- Input Nama -->
                        <div class="mb-3">
                            <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" wire:model.defer="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   placeholder="Contoh: Bencana Alam">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Input Deskripsi -->
                        <div class="mb-3">
                            <label class="form-label">Deskripsi (Opsional)</label>
                            <textarea wire:model.defer="description" class="form-control" rows="3" 
                                      placeholder="Deskripsi singkat kategori..."></textarea>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeModal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <!-- Loading indicator saat menyimpan -->
                            <span wire:loading.remove wire:target="{{ $isEditMode ? 'update' : 'store' }}">
                                {{ $isEditMode ? 'Simpan Perubahan' : 'Simpan' }}
                            </span>
                            <span wire:loading wire:target="{{ $isEditMode ? 'update' : 'store' }}">
                                Menyimpan...
                            </span>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

<script>
        document.addEventListener('livewire:init', () => {
            
            //  Buka Modal
            Livewire.on('show-modal', () => {
                
                const modalEl = document.getElementById('categoryModal');
                const myModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                
                myModal.show();
            });

            // Tutup Modal
            Livewire.on('hide-modal', () => {
                const modalEl = document.getElementById('categoryModal');
                const myModal = bootstrap.Modal.getOrCreateInstance(modalEl);
                
                myModal.hide();
            });
        });
    </script>
</div>