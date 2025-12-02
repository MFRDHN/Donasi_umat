@section('title', 'Pilih Campaign')

<div> 
    <div class="page-heading">
        <h3>Mulai Donasi</h3>
        <p class="text-subtitle text-muted">Pilih program kebaikan yang ingin Anda bantu.</p>
    </div>

    <div class="page-content">
        <section class="row">
            @forelse($campaigns as $campaign)
                @php
                    $target = $campaign->target_amount;
                    $collected = $campaign->collected_amount;
                    $percentage = $target > 0 ? ($collected / $target) * 100 : 0;
                    $percentage = min($percentage, 100);

                    // Cek apakah ID campaign ini ada di array follow kita
                    $isFollowed = in_array($campaign->campaign_id, $this->followedCampaignIds);
                @endphp

                <div class="col-12 col-md-6 col-lg-3">
                    <div class="card h-100 shadow-sm border-0 rounded-lg position-relative">
                        

                        <button 
                            class="btn {{ $isFollowed ? 'btn-danger' : 'btn-outline-danger' }} btn-sm position-absolute top-0 end-0 m-2 rounded-circle"
                            style="z-index: 10; width: 40px; height: 40px;"
                            wire:click.prevent="toggleFollow({{ $campaign->campaign_id }})"
                            wire:loading.attr="disabled">
                            <i class="bi {{ $isFollowed ? 'bi-heart-fill' : 'bi-heart' }}"></i>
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


                            <a href="{{ route('user.donasi.campaign.form', $campaign->campaign_id) }}" class="btn btn-primary btn-sm mt-auto">
                                Donasi Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Belum ada campaign aktif.</p>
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