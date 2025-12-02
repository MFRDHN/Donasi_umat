@section('title', 'Lupa Password')

<div class="row h-100">
    <div class="col-lg-5 col-12">
        <div id="auth-left">
            
            <!-- Logo -->
            <div class="auth-logo">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('gambar/Logo.png') }}" alt="Logo" style="height: 70px; width: auto;">
                </a>
            </div>

            <h1 class="auth-title">Lupa Password?</h1>
            <p class="auth-subtitle mb-5">Masukkan email Anda, dan kami akan mengirimkan link untuk reset password.</p>

            <!-- Pesan Sukses (Jika email berhasil dikirim) -->
            @if (session('emailSent'))
                <div class="alert alert-success alert-dismissible show fade">
                    {{ session('emailSent') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Form Livewire -->
            <form wire:submit.prevent="sendResetLink">
                
                <div class="form-group position-relative has-icon-left mb-4">
                    <input type="email" 
                           wire:model.lazy="email" 
                           class="form-control form-control-xl @error('email') is-invalid @enderror" 
                           placeholder="Email" 
                           required 
                           autofocus>
                    
                    <div class="form-control-icon">
                        <i class="bi bi-envelope"></i>
                    </div>
                    
                    @error('email') 
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div> 
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg shadow-lg mt-5" wire:loading.attr="disabled">
                    <span wire:loading.remove>Kirim Link Reset</span>
                    <span wire:loading>Mengirim...</span>
                </button>
            </form>

            <!-- Link Kembali ke Login -->
            <div class="text-center mt-5 text-lg fs-4">
                <p class='text-gray-600'>Ingat password Anda? <a href="{{ route('login') }}" class="font-bold">Masuk</a>.</p>
            </div>
            
        </div>
    </div>
    
    <!-- Kolom Kanan (Gambar Background) -->
    <div class="col-lg-7 d-none d-lg-block">
        <div id="auth-right">
            <!-- Gambar akan muncul lewat CSS auth.css Mazer -->
        </div>
    </div>
</div>