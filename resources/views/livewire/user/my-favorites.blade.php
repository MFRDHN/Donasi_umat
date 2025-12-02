@section('title', 'My Favorit')
<div>
    <div class="page-heading">
        <h3>Campaign Favorit Saya</h3>
        <p class="text-subtitle text-muted">Daftar program kebaikan yang Anda ikuti.</p>
    </div>

    <div class="page-content">
        <section class="row">
            
            <!-- Grid Kartu Campaign (Kita REUSE desain yang sama persis) -->
            @forelse($campaigns as $campaign)
                @php
                    $target = $campaign->target_amount;
                    $collected = $campaign->collected_amount;
                    $percentage = $target > 0 ? ($collected / $target) * 100 : 0;
                    $percentage = min($percentage, 100);
                @endphp

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100 shadow-sm border-0 rounded-lg position-relative">
                        
                        <!-- Tombol Hati (Tombol ini akan error karena kita belum copy 'otak'-nya) -->
                        <!-- ⭐️ NANTI KITA PERBAIKI TOMBOL INI ⭐️ -->
                        <button 
                            class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 rounded-circle"
                            style="z-index: 10; width: 40px; height: 40px;">
                            <i class="bi bi-heart-fill"></i>
                        </button>
                        
                        <!-- Gambar -->
                        @if($campaign->thumbnail)
                            <img src="{{ asset('storage/' . $campaign->thumbnail) }}" 
                                 class="card-img-top" alt="{{ $campaign->title }}" 
                                 style="height: 180px; object-fit: cover;">
                        @else
                            <img src="{{ asset('assets/static/images/bg/bg-1.jpg') }}" 
                                 class="card-img-top" style="height: 180px; object-fit: cover;">
                        @endif

                        <div class="card-body d-flex flex-column">
                            <!-- Judul -->
                            <h5 class="card-title fs-6 fw-bold">
                                {{ Str::limit($campaign->title, 50) }}
                            </h5>
                            
                            <!-- Progress Bar -->
                            <div class="progress mb-2" style="height: 8px;">
                                <div class="progress-bar" role="progressbar" 
                                     style="width: {{ $percentage }}%;" aria-valuenow="{{ $percentage }}"></div>
                            </div>

                            <!-- Statistik -->
                            <div class="d-flex justify-content-between small mb-3">
                                <span class="text-success fw-bold">
                                    Rp {{ number_format($collected, 0, ',', '.') }}
                                </span>
                                <span class="text-muted">
                                    {{ number_format($percentage, 0) }}%
                                </span>
                            </div>

                            <!-- Tombol Donasi -->
                            <a href="#" class="btn btn-primary btn-sm mt-auto">
                                Donasi Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <!-- ⭐️ TAMPILAN JIKA KOSONG ⭐️ -->
                <div class="col-12 text-center py-5">
                    <img src="{{ asset('assets/compiled/svg/no-data.svg') }}" alt="Kosong" style="height: 100px; opacity: 0.5;">
                    <p class="text-muted mt-3 fs-5">Anda belum mem-follow campaign apapun.</p>
                    <a href="{{ route('user.donasi') }}" class="btn btn-primary">Cari Campaign Sekarang</a>
                </div>
            @endforelse
        </section>

        <!-- Paginasi -->
        <div class="row">
            <div class="col">
                {{ $campaigns->links() }}
            </div>
        </div>
    </div>
</div>