<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bendahara') - Sistem Keuangan Sekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        /* Ditambahkan agar menu dropdown tidak berkedip saat halaman dimuat */
        [x-cloak] { display: none !important; }

        .bendahara-main input:not([type="hidden"]):not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        .bendahara-main textarea,
        .bendahara-main select {
            box-sizing: border-box;
            min-height: 46px;
            padding: 0.65rem 0.875rem;
            border: 1px solid #cbd5e1;
            border-radius: 0.75rem;
            background-color: #fff;
            color: #1e293b;
            font-family: inherit;
            font-size: 0.9375rem;
            line-height: 1.5;
            box-shadow: 0 1px 2px rgb(15 23 42 / 6%);
            transition: border-color 150ms ease, box-shadow 150ms ease;
        }

        .bendahara-main input:not([type="hidden"]):not([type="checkbox"]):not([type="radio"]):not([type="file"])::placeholder,
        .bendahara-main textarea::placeholder {
            color: #94a3b8;
            opacity: 1;
        }

        .bendahara-main input:not([type="hidden"]):not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        .bendahara-main textarea:focus,
        .bendahara-main select:focus {
            border-color: #059669;
            outline: none;
            box-shadow: 0 0 0 3px rgb(5 150 105 / 16%);
        }

        .bendahara-main textarea {
            min-height: 7rem;
            resize: vertical;
        }

        .bendahara-main input[type="file"] {
            box-sizing: border-box;
            width: 100%;
            min-height: 46px;
            padding: 0.45rem 0.6rem;
            border: 1px dashed #cbd5e1;
            border-radius: 0.75rem;
            background-color: #f8fafc;
            color: #475569;
            font-family: inherit;
            font-size: 0.875rem;
        }

        .bendahara-main input[type="file"]:focus {
            border-color: #059669;
            outline: none;
            box-shadow: 0 0 0 3px rgb(5 150 105 / 16%);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        @include('layouts.bendahara.sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            {{-- Header --}}
            @include('layouts.bendahara.header')

            <main class="bendahara-main flex-1 p-6">
                @yield('content')
            </main>

            {{-- Footer --}}
            @include('layouts.bendahara.footer')
        </div>
    </div>

    <!-- Script Alpine.js ditambahkan di sini -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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