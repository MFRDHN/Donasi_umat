<div class="container-fluid">
    <div class="page-heading mb-4">
        <h3>Laporan Keuangan</h3>
        <p class="text-muted">Cetak laporan pemasukan donasi (PDF).</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0 text-white fs-6">Filter Laporan</h4>
                </div>
                <div class="card-body p-4">
                    
                    <form wire:submit="downloadPdf">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Dari Tanggal</label>
                                <input type="date" wire:model="startDate" class="form-control">
                                @error('startDate') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Sampai Tanggal</label>
                                <input type="date" wire:model="endDate" class="form-control">
                                @error('endDate') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-danger w-100 py-2 fw-bold">
                            <span wire:loading.remove wire:target="downloadPdf">
                                <i class="bi bi-file-pdf-fill me-2"></i> Download PDF
                            </span>
                            <span wire:loading wire:target="downloadPdf">
                                Memproses...
                            </span>
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>