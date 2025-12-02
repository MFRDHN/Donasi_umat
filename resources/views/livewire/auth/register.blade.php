@section('title', 'Daftar Akun')

<div class="row h-100">
    <div class="col-lg-5 col-12">
        <div id="auth-left">
            <div class="auth-logo">
                <a href="{{ route('home') }}"><img src="{{ asset('gambar/Logo.png') }}" 
                        alt="Logo" 
                        style="height: 70px; width: 150px;"></a>
            </div>
            <h1 class="auth-title">Daftar</h1>
            <p class="auth-subtitle mb-5">Masukkan data Anda untuk mendaftar di website kami.</p>

            <!-- FORM REGISTER -->
            <form wire:submit.prevent="register">
                
                <!-- Nama Lengkap -->
                <div class="form-group position-relative has-icon-left mb-4">
                    <input type="text" wire:model.defer="name" 
                           class="form-control form-control-xl @error('name') is-invalid @enderror" 
                           placeholder="Nama Lengkap">
                    <div class="form-control-icon">
                        <i class="bi bi-person"></i>
                    </div>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Email -->
                <div class="form-group position-relative has-icon-left mb-4">
                    <input type="email" wire:model.defer="email" 
                           class="form-control form-control-xl @error('email') is-invalid @enderror" 
                           placeholder="Email">
                    <div class="form-control-icon">
                        <i class="bi bi-envelope"></i>
                    </div>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Password -->
                <div class="form-group position-relative has-icon-left mb-4">
                    <input type="password" wire:model.defer="password" 
                           class="form-control form-control-xl @error('password') is-invalid @enderror" 
                           placeholder="Password">
                    <div class="form-control-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div class="form-group position-relative has-icon-left mb-4">
                    <input type="password" wire:model.defer="password_confirmation" 
                           class="form-control form-control-xl" 
                           placeholder="Ulangi Password">
                    <div class="form-control-icon">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                </div>

                <button class="btn btn-primary btn-block btn-lg shadow-lg mt-5">Daftar Sekarang</button>
            </form>

            <div class="text-center mt-5 text-lg fs-4">
                <p class='text-gray-600'>Sudah punya akun? 
                    <a href="{{ route('login') }}" class="font-bold">Masuk</a>.
                </p>
            </div>
        </div>
    </div>
    <div class="col-lg-7 d-none d-lg-block">
        <div id="auth-right">
        </div>
    </div>
</div>