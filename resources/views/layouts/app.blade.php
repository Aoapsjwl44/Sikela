<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Siswa SIKELA Sekolah</title>
    
    <!-- Google Fonts untuk tipografi yang lebih manusiawi & rapi -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 font-['Plus_Jakarta_Sans',sans-serif] antialiased text-stone-800">

    <div class="flex min-h-screen">
        <!-- Sidebar di Kiri (Nuansa Emerald Tua) -->
        @include('layouts.siswa.sidebar-siswa')

        <!-- Bagian Kanan (Header + Konten + Footer) -->
        <div class="flex-1 flex flex-col min-w-0">
            
            <!-- Header Atas -->
            @include('layouts.siswa.header-siswa')

            <!-- Isi Halaman Dinamis (Dikasih ruang napas & max-width yang elegan) -->
            <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto">
                @yield('content')
            </main>

            <!-- Footer Bawah -->
            @include('layouts.siswa.footer-siswa')

        </div>
    </div>

    <!-- Chatbot -->
      @include('layouts.siswa.chatbot')

      <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>