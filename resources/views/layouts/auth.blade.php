<head>
    <!-- ... meta tags ... -->
    <title>@yield('title') - Autentikasi</title>

    <!-- CSS UTAMA & AUTH -->
    <link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/app-dark.css') }}">
    <link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/auth.css') }}">

    <!-- Icon -->
        <link rel="shortcut icon" href="{{ asset('icon/favicon.ico') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('icon/apple-touch-icon.png') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icon/favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('icon/favicon-16x16.png') }}">
        <link rel="manifest" href="{{ asset('icon/site.webmanifest') }}">

        
    @livewireStyles
</head>
<body>
    <div id="auth">
        @yield('content')
    </div>

    @livewireScripts
</body>