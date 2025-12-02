@section('title', 'Profil')

<div wire:key="profile-view">
    
    <div class="page-heading">
        <h3>Profil Saya</h3>
        <p class="text-subtitle text-muted">Kelola informasi akun Anda.</p>
    </div>

    <div class="page-content">
        <section class="row justify-content-center">
            
            <!-- KARTU PROFIL -->
            <div class="col-12 col-lg-6">
                <div class="card">
                    <div class="card-body text-center py-5">
                        
                        <!-- Avatar -->
                        <div class="avatar avatar-xl mb-3" style="width: 120px; height: 120px; margin: 0 auto;">
                            @if (Auth::user()->avatar)
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" 
                                     alt="Avatar" 
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <img src="{{ asset('assets/static/images/faces/1.jpg') }}" 
                                     alt="Default" 
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            @endif
                        </div>
                        
                        <!-- Info User -->
                        <h3 class="mb-0">{{ Auth::user()->name }}</h3>
                        <p class="text-muted mb-4">{{ Auth::user()->email }}</p>
                        
                        <span class="badge bg-light-primary mb-4">{{ ucfirst(Auth::user()->role) }}</span>

                        <!-- Pesan Sukses -->
                        @if (session()->has('success_profile'))
                            <div class="alert alert-success alert-dismissible show fade mt-3">
                                {{ session('success_profile') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (session()->has('success_password'))
                            <div class="alert alert-success alert-dismissible show fade mt-3">
                                {{ session('success_password') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <hr class="my-4">

                        <!-- Tombol Aksi -->
                        <div class="d-flex justify-content-center gap-3">
                            <button class="btn btn-primary" wire:click="openProfileModal">
                                <i class="bi bi-pencil-square me-2"></i> Edit Profil
                            </button>
                            <button class="btn btn-outline-secondary" wire:click="openPasswordModal">
                                <i class="bi bi-key me-2"></i> Ganti Password
                            </button>
                        </div>

                    </div>
                </div>
            </div>

        </section>
    </div>

    <!-- MODAL EDIT PROFIL -->
    <div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Profil</h5>
                    <button type="button" class="btn-close" wire:click="closeProfileModal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="updateProfileInformation">
                    <div class="modal-body">
                        <!-- Upload Foto -->
                        <div class="mb-3 text-center">
                            @if ($photo)
                                <img src="{{ $photo->temporaryUrl() }}" class="rounded-circle mb-2" 
                                width="100" height="100" style="object-fit: cover; margin: 0 auto;">
                            @endif
                            
                            <div class="mt-2">
                                <label for="photoUpload" class="btn btn-sm btn-light" style="cursor: pointer;">
                                    <i class="bi bi-camera"></i> Pilih Foto Baru
                                </label>
                                <input type="file" id="photoUpload" wire:model="photo" class="d-none" accept="image/*">
                                
                                <div wire:loading wire:target="photo" 
                                class="text-small text-primary mt-1">Sedang mengupload...</div>
                            </div>
                            @error('photo') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <!-- Input Nama -->
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" wire:model.defer="name">
                            @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <!-- Input Email -->
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" wire:model.defer="email">
                            @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" wire:click="closeProfileModal" 
                        data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL GANTI PASSWORD -->
    <div class="modal fade" id="passwordModal" tabindex="-1" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ganti Password</h5>
                    <button type="button" class="btn-close" wire:click="closePasswordModal" aria-label="Close"></button>
                </div>
                <form wire:submit.prevent="updatePassword">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" class="form-control" wire:model.defer="password">
                            @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" wire:model.defer="password_confirmation">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" wire:click="closePasswordModal" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Ubah Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SCRIPT JS MODAL -->
<!-- SCRIPT MODAL YANG LEBIH KUAT -->
<script>
    // 1. Definisikan fungsi global agar tidak hilang saat refresh
    function initModals() {
        const profileModalEl = document.getElementById('profileModal');
        const passwordModalEl = document.getElementById('passwordModal');

        if (profileModalEl && passwordModalEl) {
            const profileModal = new bootstrap.Modal(profileModalEl);
            const passwordModal = new bootstrap.Modal(passwordModalEl);

            // Event listener untuk membuka/menutup
            // Kita pakai 'window.addEventListener' agar tidak duplikat
            window.addEventListener('show-profile-modal', () => profileModal.show());
            window.addEventListener('hide-profile-modal', () => profileModal.hide());
            
            window.addEventListener('show-password-modal', () => passwordModal.show());
            window.addEventListener('hide-password-modal', () => passwordModal.hide());
        }
    }

    // 2. Jalankan saat halaman pertama kali dimuat
    document.addEventListener('livewire:init', () => {
        initModals();
    });

    // 3. ⭐️ PENTING: Jalankan LAGI setiap kali Livewire selesai update
    document.addEventListener('livewire:navigated', () => {
        initModals();
    });
</script>

</div>