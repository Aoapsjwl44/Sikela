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
    <div class="min-h-screen w-full lg:grid lg:grid-cols-[232px_minmax(0,1fr)]">
        @include('layouts.siswa.sidebar-siswa')

        <div class="flex min-w-0 flex-col">
            @include('layouts.siswa.header-siswa')

            <main class="w-full min-w-0 flex-1 px-3.5 py-5 sm:px-6 sm:py-6 md:px-8">
                @yield('content')
            </main>

            @include('layouts.siswa.footer-siswa')
        </div>
    </div>

    @include('layouts.siswa.chatbot')
    <script>
      (function () {
        document.addEventListener('input', function (e) {
          var el = e.target;
          if (!el || !el.matches('[data-live-search]')) return;
          var form = el.form;
          if (!form) return;
          clearTimeout(form.__liveSearchTimer);
          form.__liveSearchTimer = setTimeout(function () {
            if (form.requestSubmit) form.requestSubmit(); else form.submit();
          }, 450);
        });
        document.addEventListener('change', function (e) {
          var el = e.target;
          if (!el || !el.matches('[data-live-filter]')) return;
          var form = el.form;
          if (!form) return;
          if (form.requestSubmit) form.requestSubmit(); else form.submit();
        });
      })();
    </script>
</body>
</html>