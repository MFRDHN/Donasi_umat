@section('title', 'Masuk')

<div class="row h-100">
    <div class="col-lg-5 col-12">
        <div id="auth-left">
            <div class="auth-logo">
                <a href="{{ route('home') }}"><img src="{{ asset('gambar/Logo.png') }}" 
                        alt="Logo" 
                        style="height: 70px; width: 150px;"></a>
            </div>
            <h1 class="auth-title">Masuk</h1>
            <p class="auth-subtitle mb-5">Masuk dengan data akun Anda</p>

            <!-- Form Login versi Mazer + Livewire -->
            <form wire:submit.prevent="authenticate">
                
                <!-- Email -->
                <div class="form-group position-relative has-icon-left mb-4">
                    <input type="email" wire:model.defer="email" class="form-control form-control-xl @error('email') is-invalid @enderror" placeholder="Email">
                    <div class="form-control-icon">
                        <i class="bi bi-person"></i>
                    </div>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Password -->
                <div class="form-group position-relative has-icon-left mb-4">
                    <input type="password" wire:model.defer="password" class="form-control form-control-xl @error('password') is-invalid @enderror" placeholder="Password">
                    <div class="form-control-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Remember Me -->
                <div class="form-check form-check-lg d-flex align-items-end">
                    <input class="form-check-input me-2" type="checkbox" value="" id="flexCheckDefault" wire:model.defer="remember">
                    <label class="form-check-label text-gray-600" for="flexCheckDefault">
                        Ingat Saya
                    </label>
                </div>

                <!-- Tombol Submit -->
                <button class="btn btn-primary btn-block btn-lg shadow-lg mt-5">Masuk</button>

            </form>

            <div class="text-center mt-5 text-lg fs-4">
                <p class="text-gray-600">Belum punya akun? <a href="{{ route('register') }}" class="font-bold">Daftar</a>.</p>
                <p><a class="font-bold" href="{{ route('password.request') }}">Lupa password?</a>.</p>
            </div>
        </div>
    </div>
    <div class="col-lg-7 d-none d-lg-block">
        <div id="auth-right">
        </div>
    </div>
</div>