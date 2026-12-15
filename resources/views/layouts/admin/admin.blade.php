<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard Admin — SIKELA v2.0')</title>

  <!-- Tailwind CSS & Plugins -->
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'success': '#059669',
            'success-surface': '#ECFDF5',
            'on-success-surface': '#065F46',
            'warning': '#D97706',
            'warning-surface': '#FFFBEB',
            'on-warning-surface': '#92400E',
            'info': '#0284C7',
            'info-surface': '#F0F9FF',
            'on-info-surface': '#075985',
            'light-primary': '#006948',
            'light-on-primary': '#FFFFFF',
            'light-primary-container': '#00855D',
            'light-on-primary-container': '#F5FFF7',
            'light-secondary': '#006A61',
            'light-on-secondary': '#FFFFFF',
            'light-secondary-container': '#86F2E4',
            'light-on-secondary-container': '#006F66',
            'light-tertiary': '#9B3E3B',
            'light-on-tertiary': '#FFFFFF',
            'light-tertiary-container': '#BA5551',
            'light-on-tertiary-container': '#FFFBFF',
            'light-error': '#BA1A1A',
            'light-on-error': '#FFFFFF',
            'light-error-container': '#FFDAD6',
            'light-on-error-container': '#93000A',
            'light-background': '#F8FAFC',
            'light-on-background': '#0F172A',
            'light-surface': '#F8FAFC',
            'light-surface-dim': '#E2E8F0',
            'light-surface-bright': '#FFFFFF',
            'light-surface-container-lowest': '#FFFFFF',
            'light-surface-container-low': '#F1F5F9',
            'light-surface-container': '#E2E8F0',
            'light-surface-container-high': '#CBD5E1',
            'light-surface-container-highest': '#94A3B8',
            'light-on-surface': '#0F172A',
            'light-surface-variant': '#D8E6DC',
            'light-on-surface-variant': '#3D4A42',
            'light-outline': '#475569',
            'light-outline-variant': '#E2E8F0',
            'light-inverse-surface': '#1E293B',
            'light-inverse-on-surface': '#F8FAFC',
            'light-inverse-primary': '#68DBA9',
            'dark-primary': '#68DBA9',
            'dark-on-primary': '#003825',
            'dark-primary-container': '#25A475',
            'dark-on-primary-container': '#002114',
            'dark-secondary': '#6BD8CB',
            'dark-on-secondary': '#003732',
            'dark-secondary-container': '#29A195',
            'dark-on-secondary-container': '#001D1A',
            'dark-tertiary': '#FFB3AE',
            'dark-on-tertiary': '#601214',
            'dark-tertiary-container': '#DD706B',
            'dark-on-tertiary-container': '#420004',
            'dark-error': '#FFB4AB',
            'dark-error-container': '#93000A',
            'dark-on-error-container': '#FFDAD6',
            'dark-background': '#0B1326',
            'dark-on-background': '#DAE2FD',
            'dark-surface': '#0B1326',
            'dark-surface-dim': '#0B1326',
            'dark-surface-bright': '#31394D',
            'dark-surface-container-lowest': '#060E20',
            'dark-surface-container-low': '#131B2E',
            'dark-surface-container': '#171F33',
            'dark-surface-container-high': '#222A3D',
            'dark-surface-container-highest': '#2D3449',
            'dark-on-surface': '#DAE2FD',
            'dark-surface-variant': '#3D4A42',
            'dark-on-surface-variant': '#BCCAC0',
            'dark-outline': '#87948B',
            'dark-outline-variant': '#3D4A42',
            'dark-inverse-surface': '#DAE2FD',
            'dark-inverse-on-surface': '#283044',
            'dark-inverse-primary': '#006C4A',
          },
          borderRadius: {
            'sm': '4px',
            'DEFAULT': '8px',
            'md': '12px',
            'lg': '16px',
            'xl': '20px',
            'full': '9999px',
          },
          fontFamily: {
            'display': ['"Red Hat Text"', 'sans-serif'],
            'headline': ['"Red Hat Text"', 'sans-serif'],
            'title': ['"Instrument Sans"', 'sans-serif'],
            'body': ['"Instrument Sans"', 'sans-serif'],
            'label': ['"Instrument Sans"', 'sans-serif'],
            'mono': ['"Source Code Pro"', 'monospace'],
          },
          fontSize: {
            'title-lg': ['1.25rem', { lineHeight: '1.75rem', fontWeight: '600' }],
            'title-md': ['1.0625rem', { lineHeight: '1.5rem', fontWeight: '600' }],
            'headline-sm': ['1.125rem', { lineHeight: '1.625rem', fontWeight: '700' }],
            'body-md': ['0.8125rem', { lineHeight: '1.25rem' }],
            'body-sm': ['0.75rem', { lineHeight: '1.125rem' }],
            'label-lg': ['0.8125rem', { lineHeight: '1.125rem', fontWeight: '500' }],
            'label-md': ['0.75rem', { lineHeight: '1rem', fontWeight: '500' }],
            'label-sm': ['0.6875rem', { lineHeight: '1rem', fontWeight: '500' }],
            'mono-sm': ['0.75rem', { lineHeight: '1.125rem' }],
          },
        },
      },
    };
  </script>

  <!-- Google Fonts & Material Symbols -->
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&amp;family=Red+Hat+Text:wght@600;700;800&amp;family=Source+Code+Pro:wght@500;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
  </style>

  @stack('styles')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">

  <!-- Hidden Checkbox untuk Toggle Sidebar di Mobile -->
  <input type="checkbox" id="sidebar-toggle" class="peer hidden">

  <div class="flex min-h-screen">
    <!-- Sidebar Overlay untuk Mobile -->
    <label for="sidebar-toggle" class="fixed inset-0 z-40 bg-black/50 transition-opacity duration-300 peer-checked:opacity-100 peer-checked:pointer-events-auto pointer-events-none opacity-0 lg:hidden"></label>

    <!-- Pemanggilan Sidebar -->
    <div class="fixed inset-y-0 left-0 z-50 flex -translate-x-full transition-transform duration-300 peer-checked:translate-x-0 lg:static lg:translate-x-0">
      @include('layouts.admin.sidebar')
    </div>

    <!-- Main Content Wrapper -->
    <div class="flex flex-1 flex-col min-w-0">
      <!-- Pemanggilan Header -->
      @include('layouts.admin.header')

      <!-- Main Content / View Dynamic Injection -->
      <main class="flex-1 px-4 py-4 sm:px-5 lg:px-6">
        @if (session('success'))
          <div class="mb-4 flex items-start justify-between gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900">
            <div class="flex items-start gap-2">
              <span class="material-symbols-outlined mt-0.5 text-[18px] text-emerald-700">check_circle</span>
              <p class="font-body text-body-sm">{{ session('success') }}</p>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700/70 hover:text-emerald-900" aria-label="Tutup">
              <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
          </div>
        @endif

        @if (session('error'))
          <div class="mb-4 flex items-start justify-between gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-900">
            <div class="flex items-start gap-2">
              <span class="material-symbols-outlined mt-0.5 text-[18px] text-red-700">error</span>
              <p class="font-body text-body-sm">{{ session('error') }}</p>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-red-700/70 hover:text-red-900" aria-label="Tutup">
              <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
          </div>
        @endif

        @if ($errors->any())
          <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-amber-950">
            <div class="flex items-start gap-2">
              <span class="material-symbols-outlined mt-0.5 text-[18px] text-amber-700">warning</span>
              <div>
                <p class="font-label text-label-md">Periksa kembali input Anda.</p>
                <ul class="mt-1 list-disc pl-5 font-body text-body-sm">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            </div>
          </div>
        @endif

        @if (session('import_errors'))
          <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-900">
            <div class="flex items-start gap-2">
              <span class="material-symbols-outlined mt-0.5 text-[18px] text-red-700">error</span>
              <div>
                <p class="font-label text-label-md">Detail kesalahan import ({{ count(session('import_errors')) }} baris bermasalah):</p>
                <ul class="mt-1 max-h-48 list-disc overflow-auto pl-5 font-body text-body-sm">
                  @foreach (session('import_errors') as $err)
                    <li>{{ $err }}</li>
                  @endforeach
                </ul>
              </div>
            </div>
          </div>
        @endif

        @yield('content')
      </main>

      <!-- Footer -->
      @include('layouts.admin.footer')
    </div>
  </div>

  <!-- Global Script untuk Sidebar Dropdown & Toggle Mobile -->
  <script>
    (function () {
      function initSidebarDropdowns() {
        const sidebar = document.querySelector('aside');
        if (!sidebar) return;

        sidebar.querySelectorAll('.sidebar-menu-toggle').forEach(function (button) {
          const menuId = button.dataset.sidebarMenu;
          const submenu = menuId ? document.getElementById(menuId) : null;
          if (!submenu) return;

          const isOpen = button.getAttribute('aria-expanded') === 'true';
          submenu.classList.toggle('hidden', !isOpen);

          const chevron = button.querySelector('.sidebar-chevron');
          if (chevron) {
            chevron.classList.toggle('rotate-180', isOpen);
          }

          if (button.dataset.dropdownBound === 'true') return;
          button.dataset.dropdownBound = 'true';

          button.addEventListener('click', function (event) {
            event.preventDefault();

            const currentlyOpen = button.getAttribute('aria-expanded') === 'true';
            const shouldOpen = !currentlyOpen;

            button.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
            submenu.classList.toggle('hidden', !shouldOpen);

            if (chevron) {
              chevron.classList.toggle('rotate-180', shouldOpen);
            }
          });
        });
      }

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSidebarDropdowns);
      } else {
        initSidebarDropdowns();
      }
    })();
  </script>

  @stack('scripts')
</body>
</html>