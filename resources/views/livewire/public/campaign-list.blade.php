<section id="campaigns" class="py-5 bg-light">
    <div class="container">
        
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="section-title" data-aos="fade-up">Campaign Terbaru</h2>
                <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">
                    Mari bantu sesama yang membutuhkan.
                </p>
            </div>
        </div>

        <div class="row g-4">
            @forelse($campaigns as $campaign)
                
                @php
                    // Pastikan angka dibaca sebagai angka
                    $target = (float) $campaign->target_amount;
                    $collected = (float) $campaign->collected_amount;
                    
                    $percent = 0;
                    if($target > 0) {
                        $percent = ($collected / $target) * 100;
                    }
                    $percent = min($percent, 100); // Mentok di 100%
                @endphp

                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up">
                    <div class="campaign-card h-100 shadow-sm"> 
                        
                        <!-- GAMBAR -->
                        <div style="height: 200px; overflow: hidden;">
                            @if($campaign->thumbnail)
                                <img src="{{ asset('storage/' . $campaign->thumbnail) }}" class="w-100 h-100 object-fit-cover">
                            @else
                                <div class="w-100 h-100 bg-secondary d-flex align-items-center justify-content-center text-white">
                                    No Image
                                </div>
                            @endif
                        </div>

                        <div class="campaign-body p-3 d-flex flex-column">
                            <h5 class="campaign-title mb-2">{{ Str::limit($campaign->title, 35) }}</h5>
                            
                            <p class="text-muted small mb-3">
                                {{ Str::limit($campaign->description, 60) }}
                            </p>
                            
                            <!-- PROGRESS BAR -->
                            <div class="progress mb-2" style="height: 10px;">
                                <div class="progress-bar bg-primary" 
                                     role="progressbar" 
                                     style="width: {{ $percent }}%;" 
                                     aria-valuenow="{{ $percent }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100"></div>
                            </div>
                            
                            <!-- STATISTIK -->
                            <div class="d-flex justify-content-between small mb-3">
                                <div>
                                    <span class="text-muted d-block" style="font-size: 0.7rem">Terkumpul</span>
                                    <span class="fw-bold text-success">Rp {{ number_format($collected, 0, ',', '.') }}</span>
                                </div>
                                <div class="text-end">
                                    <span class="text-muted d-block" style="font-size: 0.7rem">Target</span>
                                    <span class="fw-bold">Rp {{ number_format($target, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- TOMBOL -->
                            <div class="mt-auto">
                                @auth
                                    <a href="{{ route('user.donasi.campaign.form', $campaign->campaign_id) }}" class="btn btn-primary w-100 btn-sm">Donasi Sekarang</a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary w-100 btn-sm">Login untuk Donasi</a>
                                @endauth
                            </div>

                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h4 class="text-muted">Belum ada campaign aktif.</h4>
                </div>
            @endforelse
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $campaigns->links() }}
        </div>
    </div>
</section>