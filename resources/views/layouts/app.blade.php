<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Donasi Umat</title>

    <!-- CSS UTAMA -->
    <link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/app-dark.css') }}">
    <link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/iconly.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Icon -->
    <link rel="shortcut icon" href="{{ asset('icon/favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('icon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('icon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('icon/site.webmanifest') }}">


    @livewireStyles
</head>

<body>
    <div id="app">
        
        <!-- INCLUDE SIDEBAR -->
        @include('partials.sidebar')

        <div id="main" class='layout-navbar'>
            
            <!-- INCLUDE HEADER/NAVBAR  -->
            @include('partials.navbar')

            <div id="main-content">
                <!-- KONTEN UTAMA -->
                @yield('content')
            </div>

            <!-- INCLUDE FOOTER -->
            @include('partials.footer')
            
        </div>
    </div>

    <!-- JS UTAMA MAZER -->
    <script src="{{ asset('mazer/assets/static/js/initTheme.js') }}"></script>
    <script src="{{ asset('mazer/assets/compiled/js/app.js') }}"></script>

    @livewireScripts

    <!-- HAMBURGER MENU  -->
    <script>
        
        function initMazerSidebar() {
            const sidebar = document.getElementById('sidebar');
            const burgerBtn = document.querySelector('.burger-btn');
            const sidebarHide = document.querySelector('.sidebar-hide');

            if (!sidebar) {
                
                console.warn('Sidebar element (#sidebar) not found.');
                return; 
            }

            if (burgerBtn) {
                
                burgerBtn.removeEventListener('click', toggleSidebar);
                burgerBtn.addEventListener('click', toggleSidebar);
            }

            if (sidebarHide) {
                sidebarHide.removeEventListener('click', hideSidebar);
                sidebarHide.addEventListener('click', hideSidebar);
            }

            function toggleSidebar(e) {
                e.preventDefault();
                sidebar.classList.toggle('active');
            }

            function hideSidebar(e) {
                e.preventDefault();
                sidebar.classList.remove('active');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(initMazerSidebar, 100); 
        });

        document.addEventListener('livewire:navigated', () => {
            initMazerSidebar();
            console.log(' Mazer Sidebar Re-initialized after Livewire navigation.'); 
        });
    </script>

</body>
</html>