const EXCLUDED_NAMES = new Set([
    'tracking_number',
    'tracking_key',
    'sender_code',
    'code',
    'sender_phone',
    'receiver_phone',
    'phone',
    'sender_email',
    'receiver_email',
    'email',
    'pickup_date',
    'pickup_time',
    'estimated_delivery_at',
    'date_from',
    'date_to',
    'search',
]);

const EXCLUDED_CLASSES = [
    'js-date-indo',
    'js-date-filter',
    'js-time-24hr',
    'flatpickr-input',
];

/**
 * Uppercase the first letter of each word while preserving existing uppercase acronyms (e.g. PT, FIN).
 */
export function capitalizeWordStarts(value) {
    if (typeof value !== 'string' || value === '') {
        return value;
    }

    return value.replace(/(^|[\s\-\/\(\["])([a-z\u00C0-\u024F])/g, (_match, prefix, ch) => {
        return prefix + ch.toUpperCase();
    });
}

export function shouldAutoCapitalize(el) {
    if (!el || typeof document === 'undefined' || document.body?.dataset.adminAutoCapitalize !== 'true') {
        return false;
    }

    const tag = el.tagName ? el.tagName.toUpperCase() : '';
    if (tag !== 'INPUT' && tag !== 'TEXTAREA') {
        return false;
    }

    if (tag === 'INPUT') {
        const type = (el.getAttribute('type') || 'text').toLowerCase();
        if (type !== 'text') {
            return false;
        }
    }

    if (el.readOnly || el.disabled || el.hasAttribute('data-no-capitalize') || el.hasAttribute('data-indo-date-dynamic')) {
        return false;
    }

    const form = el.form;
    if (form && String(form.getAttribute('method') || 'GET').toUpperCase() === 'GET') {
        return false;
    }

    const name = el.getAttribute('name') || '';
    if (name === '' || EXCLUDED_NAMES.has(name)) {
        return false;
    }

    if (/\[(date|time|link_map|proof_url|email|phone|code)\]$/i.test(name)) {
        return false;
    }

    return !EXCLUDED_CLASSES.some((cls) => el.classList.contains(cls));
}

function applyCapitalization(target) {
    if (!shouldAutoCapitalize(target)) {
        return;
    }

    const raw = target.value;
    const next = capitalizeWordStarts(raw);

    if (next === raw) {
        return;
    }

    const start = target.selectionStart;
    const end = target.selectionEnd;

    target.value = next;

    if (typeof start === 'number' && typeof end === 'number' && typeof target.setSelectionRange === 'function') {
        try {
            target.setSelectionRange(start, end);
        } catch {
            // Ignore selection errors on unsupported elements
        }
    }
}

if (typeof document !== 'undefined') {
    document.addEventListener(
        'input',
        (event) => {
            if (event.isComposing) {
                return;
            }
            const target = event.target;
            if (target?.dataset?.capSyncing === '1') {
                return;
            }
            applyCapitalization(target);
        },
        true
    );

    document.addEventListener(
        'compositionend',
        (event) => {
            const target = event.target;
            if (!shouldAutoCapitalize(target)) {
                return;
            }
            const before = target.value;
            applyCapitalization(target);
            if (target.value !== before) {
                target.dataset.capSyncing = '1';
                target.dispatchEvent(new Event('input', { bubbles: true }));
                target.dataset.capSyncing = '0';
            }
        },
        true
    );
}
