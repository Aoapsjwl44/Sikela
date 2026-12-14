<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal Siswa - SIKELA Sekolah</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="overflow-x-hidden bg-stone-50 font-['Plus_Jakarta_Sans',sans-serif] antialiased text-stone-800">
    <div class="min-h-screen lg:grid lg:grid-cols-[18rem_minmax(0,1fr)]">
        @include('layouts.siswa.sidebar-siswa')

        <div class="min-w-0 flex flex-col">
            @include('layouts.siswa.header-siswa')

            <main class="w-full max-w-7xl flex-1 mx-auto p-6 md:p-8">
                @yield('content')
            </main>

            @include('layouts.siswa.footer-siswa')
        </div>
    </div>

    @include('layouts.siswa.chatbot')
</body>
</html>