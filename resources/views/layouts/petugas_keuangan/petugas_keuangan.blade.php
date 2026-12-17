
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Kepala Sekolah') | SIKELA</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="bg-gray-100 text-gray-800 antialiased">

    <div class="min-h-screen flex">

        {{-- SIDEBAR --}}
        @include('layouts.petugas_keuangan.sidebar')

        {{-- AREA KONTEN --}}
        <div class="flex-1 min-w-0 flex flex-col">

            {{-- HEADER --}}
            @include('layouts.petugas_keuangan.header')

            {{-- HALAMAN --}}
            <main class="flex-1 p-4 md:p-6 lg:p-8">
                @yield('content')
            </main>

            {{-- FOOTER --}}
            @include('layouts.petugas_keuangan.footer')

        </div>

    </div>

    @stack('scripts')

</body>
</html>
