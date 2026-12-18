
const VARIANTS = {
    primary: { button: 'bg-primary hover:bg-orange-600', icon: 'text-primary bg-primary/15' },
    danger: { button: 'bg-red-600 hover:bg-red-700', icon: 'text-red-400 bg-red-500/15' },
    success: { button: 'bg-green-600 hover:bg-green-700', icon: 'text-green-400 bg-green-500/15' },
};

const ICONS = {
    primary: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    danger: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>',
    success: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    info: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
};

let dialog;

function buildDialog() {
    const root = document.createElement('div');
    root.className = 'fixed inset-0 z-[100] hidden items-center justify-center p-4';
    root.innerHTML = `
        <div data-backdrop class="absolute inset-0 bg-black/70 backdrop-blur-sm opacity-0 transition-opacity duration-200"></div>
        <div data-panel role="dialog" aria-modal="true" aria-labelledby="cafe-dialog-title" aria-describedby="cafe-dialog-message"
             class="relative w-full max-w-sm rounded-2xl border border-white/10 bg-cardBg p-6 text-center shadow-2xl shadow-black/60 opacity-0 scale-95 transition duration-200">
            <div data-icon class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"></svg>
            </div>
            <h3 id="cafe-dialog-title" data-title class="text-lg font-bold text-white"></h3>
            <p id="cafe-dialog-message" data-message class="mt-2 text-sm leading-relaxed text-gray-300"></p>
            <div class="mt-6 flex gap-3">
                <button type="button" data-cancel
                        class="flex-1 rounded-lg border border-white/15 px-4 py-2.5 text-sm font-semibold text-gray-300 transition hover:bg-white/10 hover:text-white">
                    Batal
                </button>
                <button type="button" data-ok class="flex-1 rounded-lg px-4 py-2.5 text-sm font-bold text-white transition"></button>
            </div>
        </div>`;
    document.body.appendChild(root);
    return {
        root,
        backdrop: root.querySelector('[data-backdrop]'),
        panel: root.querySelector('[data-panel]'),
        icon: root.querySelector('[data-icon]'),
        svg: root.querySelector('[data-icon] svg'),
        title: root.querySelector('[data-title]'),
        message: root.querySelector('[data-message]'),
        cancel: root.querySelector('[data-cancel]'),
        ok: root.querySelector('[data-ok]'),
    };
}

function open({ message, title, okText, variant = 'primary', alertOnly = false }) {
    dialog ??= buildDialog();
    const d = dialog;
    const style = VARIANTS[variant] ?? VARIANTS.primary;

    d.title.textContent = title || (alertOnly ? 'Pemberitahuan' : 'Konfirmasi');
    d.message.textContent = message || '';
    d.ok.textContent = okText || (alertOnly ? 'Mengerti' : 'Ya, Lanjutkan');
    d.ok.className = `flex-1 rounded-lg px-4 py-2.5 text-sm font-bold text-white transition ${style.button}`;
    d.icon.className = `mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full ${style.icon}`;
    d.svg.innerHTML = alertOnly ? ICONS.info : (ICONS[variant] ?? ICONS.primary);
    d.cancel.classList.toggle('hidden', alertOnly);

    const previouslyFocused = document.activeElement;
    d.root.classList.remove('hidden');
    d.root.classList.add('flex');
    document.body.style.overflow = 'hidden';
    requestAnimationFrame(() => {
        d.backdrop.classList.remove('opacity-0');
        d.panel.classList.remove('opacity-0', 'scale-95');
    });
    d.ok.focus();

    return new Promise((resolve) => {
        const close = (result) => {
            d.backdrop.classList.add('opacity-0');
            d.panel.classList.add('opacity-0', 'scale-95');
            document.removeEventListener('keydown', onKey, true);
            d.ok.removeEventListener('click', onOk);
            d.cancel.removeEventListener('click', onCancel);
            d.backdrop.removeEventListener('click', onCancel);
            setTimeout(() => {
                d.root.classList.add('hidden');
                d.root.classList.remove('flex');
                document.body.style.overflow = '';
                previouslyFocused?.focus?.();
                resolve(result);
            }, 180);
        };
        const onOk = () => close(true);
        const onCancel = () => close(false);
        const onKey = (e) => {
            if (e.key === 'Escape') { e.preventDefault(); close(false); }
            if (e.key === 'Tab') {
                const buttons = [d.cancel, d.ok].filter((b) => !b.classList.contains('hidden'));
                const i = buttons.indexOf(document.activeElement);
                e.preventDefault();
                buttons[(i + (e.shiftKey ? -1 : 1) + buttons.length) % buttons.length].focus();
            }
        };
        d.ok.addEventListener('click', onOk);
        d.cancel.addEventListener('click', onCancel);
        d.backdrop.addEventListener('click', onCancel);
        document.addEventListener('keydown', onKey, true);
    });
}

window.cafeConfirm = (options) => open({ ...options, alertOnly: false });
window.cafeAlert = (options) => open({ ...(typeof options === 'string' ? { message: options } : options), alertOnly: true });

document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !form.dataset.confirm) return;
    if (form.dataset.confirmed === '1') {
        delete form.dataset.confirmed;
        return;
    }

    event.preventDefault();
    const ok = await window.cafeConfirm({
        message: form.dataset.confirm,
        title: form.dataset.confirmTitle,
        okText: form.dataset.confirmOk,
        variant: form.dataset.confirmVariant,
    });

    if (ok) {
        form.dataset.confirmed = '1';
        form.requestSubmit(event.submitter ?? undefined);
    }
}, true);
