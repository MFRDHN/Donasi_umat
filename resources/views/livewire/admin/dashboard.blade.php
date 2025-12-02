@section('title', 'Dashboard Admin')

<div>
    <div class="page-heading">
        <h3>Dashboard Statistik</h3>
    </div>

    <div class="page-content">
        <section class="row">

            <!-- KOLOM KIRI (Statistik & Grafik) -->
            <div class="col-12 col-lg-9">
                
                <!-- KARTU STATISTIK -->
                <div class="row">
                    
                    <!-- Total Dana -->
                    <div class="col-6 col-lg-4 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                        <div class="stats-icon purple mb-2"><i class="iconly-boldWallet"></i></div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        <h6 class="text-muted font-semibold mb-1">Total Terkumpul</h6>
                                        <h6 class="font-extrabold mb-0 text-nowrap fs-6">Rp {{ number_format($totalDanaTerkumpul, 0, ',', '.') }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Campaign Aktif -->
                    <div class="col-6 col-lg-4 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                        <div class="stats-icon blue mb-2">
                                            <i class="iconly-boldActivity"></i> 
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                        
                                        <h6 class="text-muted font-semibold mb-1">Campaign Aktif</h6>
                                        <h6 class="font-extrabold mb-0 fs-6">{{ $totalCampaignsAktif }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Donatur -->
                                        <div class="col-6 col-lg-4 col-md-6">
                        <div class="card">
                            <div class="card-body px-4 py-4-5">
                                <div class="row">
                                    <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                        <div class="stats-icon green mb-2">
                                            <i class="iconly-boldProfile"></i> 
                                        </div>
                                    </div>
                                    <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7"> 
                                        <h6 class="text-muted font-semibold mb-1">Total Donatur</h6>
                                        <h6 class="font-extrabold mb-0 fs-6">{{ $totalDonatur }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div> 
                
                <!-- GRAFIK -->
                <div class="row mt-2">
                    <!-- Diagram Batang -->
                    <div class="col-12 col-lg-8">
                        <div class="card h-100">
                            <div class="card-header">
                                <h4>Tren Donasi (Tahun Ini)</h4>
                            </div>
                            <div class="card-body">
                                <div wire:ignore id="chart-donasi-batang"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Diagram Donat -->
                    <div class="col-12 col-lg-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h4>Kategori Populer</h4>
                            </div>
                            <div class="card-body">
                                <div wire:ignore id="chart-donasi-donat"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div> 

            <!--  PENDING -->
            <div class="col-12 col-lg-3">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="text-white mb-0 fs-6">Verifikasi Pending</h5>
                    </div>
                    <div class="card-content pb-4">
                        
                        @forelse($recentDonations as $donasi)
                            <div class="recent-message d-flex px-3 py-3 border-bottom align-items-center hover-bg-light">
                                <div class="avatar avatar-lg me-2">
                                    @if($donasi->user && $donasi->user->avatar)
                                        <img src="{{ asset('storage/'.$donasi->user->avatar) }}" style="object-fit:cover;">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($donasi->donor_name) }}&background=random&color=fff&size=50">
                                    @endif
                                </div>
                                <div class="name flex-grow-1 overflow-hidden">
                                    <h6 class="mb-0 fs-6 font-bold text-truncate">{{ $donasi->donor_name }}</h6>
                                    <div class="d-flex flex-column">
                                        <span class="text-success fw-bold small">Rp {{ number_format($donasi->amount, 0, ',', '.') }}</span>
                                        <small class="text-muted" style="font-size: 0.65rem;">
                                            {{ $donasi->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="px-4 py-5 text-center">
                                <i class="bi bi-check-circle text-success fs-1"></i>
                                <p class="text-muted small mt-2">Semua aman! Tidak ada donasi pending.</p>
                            </div>
                        @endforelse

                        <div class="px-3 mt-4">
                            <a href="{{ route('admin.donasi.laporans') }}" class='btn btn-block btn-outline-primary font-bold btn-sm'>
                                Lihat Semua Pending
                            </a>
                        </div>

                    </div>
                </div>
            </div> 
            
        </section>
    </div>

    <!-- SCRIPT GRAFIK -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        function renderDashboardCharts() {
            
            const chartBatangEl = document.querySelector("#chart-donasi-batang");
            const chartDonatEl = document.querySelector("#chart-donasi-donat");
            
            if(chartBatangEl) chartBatangEl.innerHTML = "";
            if(chartDonatEl) chartDonatEl.innerHTML = "";

            // --- Grafik Batang ---
            if(chartBatangEl) {
                var optionsBar = {
                    series: [{ name: 'Total (Rp)', data: @json($chartDonasiData) }],
                    chart: { type: 'bar', height: 300, fontFamily: 'Nunito, sans-serif', toolbar: {show: false} },
                    plotOptions: { bar: { horizontal: false, columnWidth: '50%', borderRadius: 5 } },
                    dataLabels: { enabled: false },
                    xaxis: { categories: @json($chartDonasiBulan) },
                    yaxis: { labels: { formatter: function (val) { return val / 1000 + "k"; } } },
                    colors: ['#435ebe'],
                    grid: { borderColor: '#f1f1f1' }
                };
                var chartBar = new ApexCharts(chartBatangEl, optionsBar);
                chartBar.render();
            }

            // --- Grafik Donat ---
            if(chartDonatEl) {
                var optionsDonut = {
                    series: @json($chartKategoriData),
                    chart: { type: 'donut', height: 280, fontFamily: 'Nunito, sans-serif' },
                    labels: @json($chartKategoriLabel),
                    colors: ['#435ebe', '#57caeb', '#5ddab4', '#ff7976', '#9694ff'],
                    legend: { position: 'bottom' },
                    dataLabels: { enabled: false }
                };

                if(@json(count($chartKategoriData)) > 0){
                    var chartDonut = new ApexCharts(chartDonatEl, optionsDonut);
                    chartDonut.render();
                } else {
                    chartDonatEl.innerHTML = "<div class='text-center text-muted py-5'>Belum ada data kategori.</div>";
                }
            }
        }

        document.addEventListener('livewire:init', renderDashboardCharts);

        document.addEventListener('livewire:navigated', renderDashboardCharts);
    </script>
</div>