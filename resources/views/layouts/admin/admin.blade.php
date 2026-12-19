<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard Admin â€” SIKELA v2.0')</title>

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

    /* Admin-only: neat neutral scrollbar for page/modal/form scroll areas. */
    .admin-shell {
      scrollbar-width: thin;
      scrollbar-color: #cbd5e1 transparent;
    }
    .admin-shell::-webkit-scrollbar,
    .admin-shell ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }
    .admin-shell::-webkit-scrollbar-track,
    .admin-shell ::-webkit-scrollbar-track {
      background: transparent;
      border-radius: 9999px;
      margin: 6px;
    }
    .admin-shell::-webkit-scrollbar-thumb,
    .admin-shell ::-webkit-scrollbar-thumb {
      background-color: #cbd5e1;
      border-radius: 9999px;
      border: 2px solid transparent;
      background-clip: padding-box;
      min-height: 36px;
    }
    .admin-shell::-webkit-scrollbar-thumb:hover,
    .admin-shell ::-webkit-scrollbar-thumb:hover {
      background-color: #94a3b8;
    }
    .admin-shell::-webkit-scrollbar-corner,
    .admin-shell ::-webkit-scrollbar-corner {
      background: transparent;
    }

    /* Admin-only: hide visible scrollbar on tables while keeping scroll/drag/swipe usable. */
    .admin-shell .overflow-x-auto {
      scrollbar-width: none;
      -ms-overflow-style: none;
    }
    .admin-shell .overflow-x-auto::-webkit-scrollbar {
      display: none;
      width: 0;
      height: 0;
    }

    /* Admin-only: unify input focus to green with smooth transition. */
    .admin-shell :is(input, textarea, select):not([type="checkbox"]):not([type="radio"]):not([type="range"]):not([type="file"]):not([type="hidden"]) {
      transition: border-color 180ms ease-in-out, box-shadow 180ms ease-in-out, background-color 180ms ease-in-out, color 180ms ease-in-out;
    }
    .admin-shell :is(input, textarea, select):not([type="checkbox"]):not([type="radio"]):not([type="range"]):not([type="hidden"]):focus,
    .admin-shell :is(input, textarea, select):not([type="checkbox"]):not([type="radio"]):not([type="range"]):not([type="hidden"]):focus-visible {
      border-color: #059669 !important;
      outline: none !important;
      box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.16) !important;
      --tw-ring-color: rgba(5, 150, 105, 0.16) !important;
      --tw-ring-offset-shadow: 0 0 #0000 !important;
      --tw-ring-shadow: 0 0 0 3px rgba(5, 150, 105, 0.16) !important;
    }
    .admin-shell :is(input[type="checkbox"], input[type="radio"]) {
      accent-color: #059669;
    }
    .admin-shell :is(input[type="checkbox"], input[type="radio"]):focus-visible {
      outline: 2px solid #10B981;
      outline-offset: 2px;
      box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.16);
    }

    /* Admin action buttons: one consistent shape, size, and hover behaviour. */
    .admin-action {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 2.25rem;
      height: 2.25rem;
      flex: 0 0 2.25rem;
      padding: 0;
      margin: 0;
      line-height: 0;
      vertical-align: middle;
      border-radius: 0.5rem;
      border: 1px solid #E2E8F0;
      background-color: #FFFFFF;
      color: #475569;
      transition: background-color 150ms ease, border-color 150ms ease, color 150ms ease, box-shadow 150ms ease;
    }
    .admin-action svg {
      width: 1rem;
      height: 1rem;
      display: block;
      flex-shrink: 0;
    }
    .admin-action:hover {
      background-color: #ECFDF5;
      border-color: #A7F3D0;
      color: #047857;
    }
    .admin-action:focus-visible {
      outline: none;
      box-shadow: 0 0 0 2px #FFFFFF, 0 0 0 4px rgba(5, 150, 105, 0.35);
    }
    .admin-action:disabled,
    .admin-action[aria-disabled="true"] {
      cursor: not-allowed;
      opacity: 0.4;
    }
    .admin-action:disabled:hover,
    .admin-action[aria-disabled="true"]:hover {
      background-color: #FFFFFF;
      border-color: #E2E8F0;
      color: #475569;
    }
    .admin-action--danger:hover {
      background-color: #FFF1F2;
      border-color: #FECDD3;
      color: #BE123C;
    }
    .admin-action--danger:focus-visible {
      box-shadow: 0 0 0 2px #FFFFFF, 0 0 0 4px rgba(225, 29, 72, 0.35);
    }
    .admin-action--solid {
      background-color: #047857;
      border-color: #047857;
      color: #FFFFFF;
    }
    .admin-action--solid:hover {
      background-color: #065F46;
      border-color: #065F46;
      color: #FFFFFF;
    }
    /* Keep action forms/buttons on the same baseline in table action cells. */
    .admin-shell td form.inline-flex {
      margin: 0;
      align-items: center;
    }
  </style>

  @stack('styles')
</head>
<body class="admin-shell bg-light-surface text-light-on-surface font-body antialiased">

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
        @if (session('success') || session('error') || $errors->any() || session('import_errors'))
          <div id="admin-toast-stack" class="pointer-events-none fixed right-4 top-20 z-[70] flex w-[min(calc(100vw-2rem),24rem)] flex-col gap-2 sm:right-6" aria-live="polite" aria-atomic="true">
            @if (session('success'))
              <x-admin.alert variant="success" class="pointer-events-auto">{{ session('success') }}</x-admin.alert>
            @endif

            @if (session('error'))
              <x-admin.alert variant="error" class="pointer-events-auto">{{ session('error') }}</x-admin.alert>
            @endif

            @if ($errors->any())
              <x-admin.alert variant="warning" title="Periksa kembali input Anda." class="pointer-events-auto">
                <ul class="list-disc space-y-0.5 pl-5">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </x-admin.alert>
            @endif

            @if (session('import_errors'))
              <x-admin.alert variant="error" title="Detail kesalahan import ({{ count(session('import_errors')) }} baris bermasalah):" class="pointer-events-auto">
                <ul class="max-h-48 list-disc space-y-0.5 overflow-auto pl-5">
                  @foreach (session('import_errors') as $err)
                    <li>{{ $err }}</li>
                  @endforeach
                </ul>
              </x-admin.alert>
            @endif
          </div>
        @endif

        @yield('content')
      </main>

      <!-- Footer -->
      @include('layouts.admin.footer')
    </div>
  </div>

  <x-admin.confirm-dialog />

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
  <script>
    (function () {
      function dismissAdminAlert(alert) {
        if (!alert || alert.dataset.adminAlertClosing === 'true') return;
        alert.dataset.adminAlertClosing = 'true';
        if (alert.__adminAlertTimer) {
          clearTimeout(alert.__adminAlertTimer);
          alert.__adminAlertTimer = null;
        }
        alert.style.pointerEvents = 'none';
        alert.style.transition = 'opacity 180ms ease, transform 180ms ease';
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-6px)';
        setTimeout(function () {
          if (alert && alert.isConnected) alert.remove();
        }, 190);
      }

      function initAdminAlerts(root) {
        (root || document).querySelectorAll('[data-admin-alert]').forEach(function (alert) {
          if (alert.__adminAlertInit) return;
          alert.__adminAlertInit = true;

          var closeBtn = alert.querySelector('[data-admin-alert-close]');
          if (closeBtn) {
            closeBtn.addEventListener('click', function () {
              dismissAdminAlert(alert);
            });
          }

          var timeout = parseInt(alert.getAttribute('data-admin-alert-timeout') || '3000', 10);
          if (!Number.isNaN(timeout) && timeout > 0) {
            alert.__adminAlertTimer = setTimeout(function () {
              dismissAdminAlert(alert);
            }, timeout);
          }
        });
      }

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
          initAdminAlerts(document);
        });
      } else {
        initAdminAlerts(document);
      }
    })();
  </script>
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
