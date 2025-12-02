<div id="sidebar">
    <div class="sidebar-wrapper active">
        {{-- Header Sidebar --}}
        <div class="sidebar-header position-relative">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">
                    <a href="{{ Auth::user()->role == 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" wire:navigate>
                        <img src="{{ asset('gambar/Logo.png') }} " 
                             alt="Logo" 
                             style="height: 70px; width: 150px;">
                    </a>
                </div>
                
                {{-- ⭐️ TOMBOL PENYEMBUNYI SIDEBAR UNTUK MOBILE (Mazer Default) ⭐️ --}}
                <div class="sidebar-toggler x">
                    <a href="#" class="sidebar-hide d-xl-none d-block">
                        <i class="bi bi-x bi-middle"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Menu --}}
        <div class="sidebar-menu">
            <ul class="menu">
                
                <!-- KHUSUS ADMIN -->
                @if(Auth::check() && Auth::user()->role == 'admin')
                    
                    <li class="sidebar-title">Menu Admin</li>

                    <li class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}" wire:navigate class="sidebar-link">
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('admin.campaigns') ? 'active' : '' }}">
                        <a href="{{route('admin.campaigns') }}" wire:navigate class="sidebar-link">
                            <i class="bi bi-people-fill"></i>
                            <span>Campaign</span>
                        </a>
                    </li>

                     <li class="sidebar-item {{ request()->routeIs('admin.donatur.manages') ? 'active' : '' }}">
                        <a href="{{route('admin.donatur.manages') }}" wire:navigate class="sidebar-link">
                            <i class="bi bi-person-vcard"></i>
                            <span>Donatur</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('admin.categories') ? 'active' : '' }}">
                        <a href="{{route('admin.categories')}}" wire:navigate class="sidebar-link">
                            <i class="bi bi-stack"></i>
                            <span>Kategori</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('admin.donasi.laporans') ? 'active' : '' }}">
                        <a href="{{route('admin.donasi.laporans')}}" class="sidebar-link" wire:navigate>
                            <i class="bi bi-journals"></i>
                            <span>Laporan</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('admin.log') ? 'active' : '' }}">
                        <a href="{{ route('admin.log') }}" class="sidebar-link" wire:navigate>
                            <i class="bi bi-recycle"></i>
                            <span>Log Aktifitas</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                        <a href="{{ route('admin.profile') }}" class="sidebar-link" wire:navigate>
                            <i class="bi bi-person-circle"></i>
                            <span>Profil</span>
                        </a>
                    </li>
                

                <!--KHUSUS USER (DONATUR) -->
                @elseif(Auth::check() && Auth::user()->role == 'user')

                    <li class="sidebar-title">Menu Donatur</li>

                    <li class="sidebar-item {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('user.dashboard') }}" wire:navigate class="sidebar-link">
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard Saya</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('user.riwayat') ? 'active' : '' }}">
                        <a href="{{ route('user.riwayat') }}" wire:navigate class="sidebar-link">
                            <i class="bi bi-clock-history"></i>
                            <span>Riwayat Donasi</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('user.favorites') ? 'active' : '' }}">
                        <a href="{{ route('user.favorites') }}" wire:navigate class='sidebar-link'>
                            <i class="bi bi-bookmark-heart"></i>
                            <span>Campaign Favorit</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('user.donasi') ? 'active' : '' }}">
                        <a href="{{ route('user.donasi') }}" wire:navigate class="sidebar-link">
                            <i class="bi bi-cash-coin"></i>
                            <span>Donasi Sekarang</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('user.profile') ? 'active' : '' }}">
                        <a href="{{ route('user.profile') }}" class="sidebar-link" wire:navigate>
                            <i class="bi bi-person-circle"></i>
                            <span>Profil</span>
                        </a>
                    </li>

                @endif


                <!-- LOGOUT (UNTUK SEMUA) -->
                <li class="sidebar-title">Akun</li>

                <li class="sidebar-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="#" class="sidebar-link text-danger" onclick="event.preventDefault(); this.closest('form').submit();">
                            <i class="bi bi-box-arrow-left"></i>
                            <span>Logout</span>
                        </a>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
<style>
    #sidebar::-webkit-scrollbar{
        display:none;
    }
</style>