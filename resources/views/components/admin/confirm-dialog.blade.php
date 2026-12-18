{{-- Admin-only confirmation dialog + toast notifications. Used by the admin layout. --}}
<div
    id="admin-confirm-dialog"
    class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-950/50 p-4 backdrop-blur-[2px]"
    role="dialog"
    aria-modal="true"
    aria-labelledby="admin-confirm-title"
    aria-describedby="admin-confirm-message"
    aria-hidden="true"
>
    <div class="w-full max-w-md overflow-hidden rounded-xl border border-slate-200 bg-white shadow-2xl">
        <div class="flex items-start gap-3 px-5 pt-5">
            <span id="admin-confirm-icon" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-rose-50 text-rose-600 ring-1 ring-rose-100">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
            </span>
            <div class="min-w-0 flex-1">
                <h3 id="admin-confirm-title" class="font-headline text-[16px] font-semibold leading-6 text-slate-900">Konfirmasi Tindakan</h3>
                <p id="admin-confirm-message" class="mt-1 font-body text-[13px] leading-5 text-slate-600">Apakah Anda yakin ingin melanjutkan?</p>
            </div>
            <button type="button" data-admin-confirm-cancel class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-slate-400/40" aria-label="Tutup konfirmasi">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <div class="mt-5 flex items-center justify-end gap-2 border-t border-slate-100 bg-slate-50/70 px-5 py-3">
            <button type="button" data-admin-confirm-cancel class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 font-label text-[12px] text-slate-700 transition hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-slate-400/40">
                Batal
            </button>
            <button type="button" id="admin-confirm-ok" class="inline-flex items-center justify-center rounded-lg bg-rose-600 px-3.5 py-2 font-label text-[12px] text-white shadow-sm shadow-rose-900/10 transition hover:bg-rose-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/40">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>

<div id="admin-toast-container" class="pointer-events-none fixed inset-x-0 bottom-4 z-[90] flex flex-col items-center gap-2 px-4 sm:items-end sm:pr-6" aria-live="polite" aria-atomic="false"></div>

<script>
    (function () {
        if (window.AdminUI && window.AdminUI.ready) return;

        const dialog = document.getElementById('admin-confirm-dialog');
        const titleEl = document.getElementById('admin-confirm-title');
        const messageEl = document.getElementById('admin-confirm-message');
        const iconEl = document.getElementById('admin-confirm-icon');
        const okBtn = document.getElementById('admin-confirm-ok');
        const cancelBtns = dialog ? dialog.querySelectorAll('[data-admin-confirm-cancel]') : [];
        const toastContainer = document.getElementById('admin-toast-container');

        let pendingForm = null;
        let lastTrigger = null;

        const dangerIconClass = 'flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-rose-50 text-rose-600 ring-1 ring-rose-100';
        const primaryIconClass = 'flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100';
        const dangerBtnClass = 'inline-flex items-center justify-center rounded-lg bg-rose-600 px-3.5 py-2 font-label text-[12px] text-white shadow-sm shadow-rose-900/10 transition hover:bg-rose-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500/40';
        const primaryBtnClass = 'inline-flex items-center justify-center rounded-lg bg-emerald-700 px-3.5 py-2 font-label text-[12px] text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500/40';

        function closeDialog() {
            if (!dialog) return;
            dialog.classList.add('hidden');
            dialog.classList.remove('flex');
            dialog.setAttribute('aria-hidden', 'true');
            pendingForm = null;
            if (lastTrigger && typeof lastTrigger.focus === 'function') lastTrigger.focus();
            lastTrigger = null;
        }

        function openDialog(form) {
            if (!dialog) return;
            const variant = (form.dataset.adminConfirmVariant || 'danger').toLowerCase();
            const isDanger = variant === 'danger';

            pendingForm = form;
            lastTrigger = document.activeElement;
            titleEl.textContent = form.dataset.adminConfirmTitle || 'Konfirmasi Tindakan';
            messageEl.textContent = form.dataset.adminConfirm || 'Apakah Anda yakin ingin melanjutkan?';
            okBtn.textContent = form.dataset.adminConfirmLabel || 'Ya, Lanjutkan';
            iconEl.className = isDanger ? dangerIconClass : primaryIconClass;
            okBtn.className = isDanger ? dangerBtnClass : primaryBtnClass;

            dialog.classList.remove('hidden');
            dialog.classList.add('flex');
            dialog.setAttribute('aria-hidden', 'false');
            okBtn.focus();
        }

        document.addEventListener('submit', function (event) {
            const form = event.target;
            if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-admin-confirm')) return;

            if (form.dataset.adminConfirmed === 'true') {
                delete form.dataset.adminConfirmed;
                return;
            }

            event.preventDefault();
            openDialog(form);
        }, true);

        if (okBtn) {
            okBtn.addEventListener('click', function () {
                const form = pendingForm;
                closeDialog();
                if (!form) return;
                form.dataset.adminConfirmed = 'true';
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            });
        }

        cancelBtns.forEach(function (btn) {
            btn.addEventListener('click', closeDialog);
        });

        if (dialog) {
            dialog.addEventListener('click', function (event) {
                if (event.target === dialog) closeDialog();
            });
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && dialog && !dialog.classList.contains('hidden')) {
                closeDialog();
            }
        });

        const toastStyles = {
            success: { border: 'border-emerald-200/80', accent: 'bg-emerald-500', iconWrap: 'bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100', path: 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },
            error: { border: 'border-rose-200/80', accent: 'bg-rose-500', iconWrap: 'bg-rose-50 text-rose-600 ring-1 ring-rose-100', path: 'M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z' },
            warning: { border: 'border-amber-200/80', accent: 'bg-amber-500', iconWrap: 'bg-amber-50 text-amber-600 ring-1 ring-amber-100', path: 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z' },
            info: { border: 'border-sky-200/80', accent: 'bg-sky-500', iconWrap: 'bg-sky-50 text-sky-600 ring-1 ring-sky-100', path: 'M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z' },
        };

        function toast(message, variant, timeout) {
            if (!toastContainer || !message) return;
            const style = toastStyles[variant] || toastStyles.info;

            const el = document.createElement('div');
            el.className = 'pointer-events-auto relative flex w-full max-w-sm items-start gap-3 overflow-hidden rounded-xl border bg-white px-4 py-3.5 pr-10 shadow-lg shadow-slate-200/70 ' + style.border;
            el.setAttribute('role', 'status');
            el.style.transition = 'opacity 180ms ease, transform 180ms ease';
            el.style.opacity = '0';
            el.style.transform = 'translateY(8px)';

            const accent = document.createElement('span');
            accent.className = 'absolute inset-y-0 left-0 w-1 ' + style.accent;
            accent.setAttribute('aria-hidden', 'true');

            const iconWrap = document.createElement('span');
            iconWrap.className = 'mt-0.5 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg ' + style.iconWrap;

            const icon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            icon.setAttribute('class', 'h-[18px] w-[18px]');
            icon.setAttribute('fill', 'none');
            icon.setAttribute('viewBox', '0 0 24 24');
            icon.setAttribute('stroke', 'currentColor');
            icon.setAttribute('stroke-width', '1.8');
            icon.setAttribute('aria-hidden', 'true');
            const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            path.setAttribute('stroke-linecap', 'round');
            path.setAttribute('stroke-linejoin', 'round');
            path.setAttribute('d', style.path);
            icon.appendChild(path);
            iconWrap.appendChild(icon);

            const text = document.createElement('p');
            text.className = 'min-w-0 flex-1 pt-0.5 font-body text-[12px] leading-5 text-slate-700';
            text.textContent = String(message);

            const close = document.createElement('button');
            close.type = 'button';
            close.className = 'absolute right-2.5 top-2.5 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-slate-400 transition hover:bg-slate-100 hover:text-slate-700';
            close.setAttribute('aria-label', 'Tutup notifikasi');
            close.innerHTML = '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>';
            close.addEventListener('click', function () { el.remove(); });

            el.appendChild(accent);
            el.appendChild(iconWrap);
            el.appendChild(text);
            el.appendChild(close);
            toastContainer.appendChild(el);
            requestAnimationFrame(function () { el.style.opacity = '1'; el.style.transform = 'translateY(0)'; });

            const delay = Number(timeout) > 0 ? Number(timeout) : 4000;
            window.setTimeout(function () {
                el.classList.add('opacity-0');
                el.style.transition = 'opacity 200ms ease';
                window.setTimeout(function () { el.remove(); }, 220);
            }, delay);
        }

        window.AdminUI = window.AdminUI || {};
        window.AdminUI.ready = true;
        window.AdminUI.toast = toast;
        window.AdminUI.confirm = openDialog;
        window.AdminUI.closeConfirm = closeDialog;
    })();
</script>
