@section('title', 'Form Donasi')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            
            <!-- Card Utama -->
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                
                <!-- Header Card dengan Gradient -->
                <div class="card-header text-white p-4 text-center" 
                    style="background: linear-gradient(45deg, #435ebe, #25396f);">
                    <h4 class="mb-1 text-white fw-bold"><i class="bi bi-heart-fill me-2 text-danger">
                    </i> Konfirmasi Donasi</h4>
                    <p class="mb-0 text-white-50 small">Lengkapi data di bawah untuk menyelesaikan kebaikan Anda.</p>
                </div>

                <div class="card-body p-4 p-md-5">

                    <!-- Notifikasi -->
                    @if (session()->has('message'))
                        <div class="alert alert-success alert-dismissible show fade mb-4">
                            <i class="bi bi-check-circle me-2"></i> {{ session('message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if (session()->has('error'))
                        <div class="alert alert-danger alert-dismissible show fade mb-4">
                            <i class="bi bi-exclamation-circle me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form wire:submit.prevent="saveDonation">
                        <div class="row g-5"> 
                            <!-- KOLOM KIRI -->
                            <div class="col-12 col-lg-6" style="border-right: 1px solid #eee;">
                                <h6 class="text-primary fw-bold mb-4 text-uppercase small" style="letter-spacing: 1px;">
                                    <i class="bi bi-info-circle-fill me-2"></i>Rincian Donasi
                                </h6>

                                <!-- Info Campaign -->
                                <div class="d-flex align-items-center p-3 bg-light border rounded-3 mb-4">
                                    <div class="me-3">
                                        <span class="bg-primary text-white p-2 rounded-circle d-flex align-items-center justify-content-center"
                                        style="width: 40px; height: 40px;">
                                            <i class="bi bi-flag-fill fs-5"></i>
                                        </span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="text-muted d-block small text-uppercase fw-bold" style="font-size: 0.7rem;">Tujuan Donasi</span>
                                        <h6 class="text-primary fw-bold mb-0">{{ $campaignTitle }}</h6>
                                    </div>
                                </div>

                                <!-- Nominal -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark">Jumlah Donasi <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-light fw-bold text-dark">Rp</span>
                                        <input type="number" wire:model="amount" class="form-control fw-bold fs-4 @error('amount') is-invalid @enderror" placeholder="0">
                                    </div>
                                    @error('amount') <small class="text-danger">{{ $message }}</small> @enderror
                                    <div class="form-text text-muted small">Minimal Rp 10.000</div>
                                </div>

                                <!-- Nama Donatur -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark">Nama Donatur <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                        <input type="text" wire:model="donorName" class="form-control @error('donorName') is-invalid @enderror" placeholder="Nama Lengkap">
                                    </div>
                                    @error('donorName') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <!-- Catatan -->
                                <div class="mb-3">
                                    <label class="form-label fw-bold text-dark">Pesan / Doa (Opsional)</label>
                                    <textarea wire:model="notes" class="form-control" rows="3" placeholder="Tuliskan pesan atau doa baik Anda di sini..."></textarea>
                                </div>
                            </div>

                            <!-- KOLOM KANAN -->
                            <div class="col-12 col-lg-6">
                                <h6 class="text-primary fw-bold mb-4 text-uppercase small" style="letter-spacing: 1px;">
                                    <i class="bi bi-bank2 me-2"></i>Verifikasi Transfer
                                </h6>

                                <!--  Bank Tujuan -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark">Transfer Ke Bank <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-arrow-right-circle-fill text-primary"></i></span>
                                        <select wire:model="bankName" class="form-select form-select-lg @error('bankName') is-invalid @enderror">
                                            <option value="">-- Pilih Rekening Tujuan --</option>
                                            @foreach($banks as $bank)
                                                <option value="{{ $bank }}">{{ $bank }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('bankName') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <!-- No Rekening Pengirim (Highlight) -->
                                <div class="mb-4">
                                    <div class="p-3 rounded-3 border border-warning" style="background-color: #fff9e6;">
                                        <label class="form-label fw-bold text-dark">Nomor Rekening Pengirim (Anda) <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-credit-card-2-front"></i></span>
                                            <input type="text" wire:model="senderAccountNumber" 
                                            class="form-control border-start-0 @error('senderAccountNumber') is-invalid @enderror" placeholder="Masukkan No. Rekening / ID E-Wallet">
                                        </div>
                                        <small class="text-muted mt-1 d-block">
                                            <i class="bi bi-info-circle-fill me-1"></i> Digunakan admin untuk mencocokkan mutasi bank.
                                        </small>
                                        @error('senderAccountNumber') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>

                                <!-- Upload Bukti -->
                                <div class="mb-3">
                                    <label class="form-label fw-bold text-dark">Bukti Transfer <span class="text-danger">*</span></label>
                                    
                                    <div class="p-3 text-center rounded-3 position-relative bg-light" 
                                         style="border: 2px dashed {{ $errors->has('proofImage') ? '#dc3545' : '#cbd5e1' }}; transition: all 0.3s ease;">
                                        
                                        <!-- Loading Indicator -->
                                        <div wire:loading wire:target="proofImage" 
                                            class="position-absolute top-50 start-50 translate-middle z-3 bg-white p-2 rounded shadow">
                                            <div class="spinner-border text-primary spinner-border-sm" role="status"></div> Mengunggah...
                                        </div>

                                        @if ($proofImage)
                                            <!-- Preview Gambar -->
                                            <div class="position-relative d-inline-block">
                                                <img src="{{ $proofImage->temporaryUrl() }}" class="img-fluid rounded shadow-sm border" 
                                                style="max-height: 180px;">
                                                <button type="button" wire:click="$set('proofImage', null)"
                                                 class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 rounded-circle shadow" title="Hapus">
                                                    <i class="bi bi-x"></i>
                                                </button>
                                            </div>
                                            <p class="text-success small mt-2 fw-bold"><i 
                                            class="bi bi-check-circle-fill"></i> Siap dikirim</p>
                                        @else
                                            <!-- Placeholder Upload -->
                                            <div style="cursor: pointer;" onclick="document.getElementById('fileInput').click()">
                                                <i class="bi bi-cloud-arrow-up-fill fs-1 text-muted mb-2 d-block"></i>
                                                <p class="mb-1 fw-bold text-dark">Klik untuk Upload Bukti</p>
                                                <p class="small text-muted mb-0">Format: JPG, PNG (Max 2MB)</p>
                                            </div>
                                        @endif

                                        <input type="file" id="fileInput" wire:model="proofImage" class="d-none" accept="image/*">
                                    </div>
                                    @error('proofImage') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>

                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Tombol Aksi (Batal & Kirim) -->
                        <div class="d-flex justify-content-center gap-3">
                            
                            <!-- Tombol Batal -->
                            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-4 py-3 fw-bold fs-5 shadow-sm" style="border-radius: 50px; min-width: 150px;">
                                <i class="bi bi-arrow-left me-2"></i> Batalkan
                            </a>

                            <!-- Tombol Submit -->
                            <button type="submit" class="btn btn-primary px-5 py-3 fw-bold fs-5 shadow-sm" style="min-width: 250px; border-radius: 50px;" wire:loading.attr="disabled">
                                <span wire:loading.remove><i class="bi bi-send-fill me-2"></i> Kirim Konfirmasi</span>
                                <span wire:loading><span class="spinner-border spinner-border-sm me-2"></span> Memproses...</span>
                            </button>
                            
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>