const STORAGE_KEYS = {
    remarks: 'finexpress.shipment_history.remarks',
    location: 'finexpress.shipment_history.location',
};

const DATALIST_IDS = {
    remarks: 'history_remarks_suggestions',
    location: 'history_location_suggestions',
};

const MAX_HISTORY_ITEMS = 100;

function loadHistoryList(key) {
    try {
        const raw = window.localStorage.getItem(key);
        const parsed = raw ? JSON.parse(raw) : [];

        return Array.isArray(parsed)
            ? parsed.filter((item) => typeof item === 'string' && item.trim() !== '')
            : [];
    } catch {
        return [];
    }
}

function saveHistoryList(key, items) {
    try {
        window.localStorage.setItem(key, JSON.stringify(items));
    } catch {
        // Ignore storage quota or private-mode errors
    }
}

function renderDatalist(datalistId, items) {
    const datalist = document.getElementById(datalistId);
    if (!datalist) {
        return;
    }

    datalist.replaceChildren(
        ...items.map((value) => {
            const option = document.createElement('option');
            option.value = value;
            return option;
        })
    );
}

function mergeUniqueValues(existing, incoming) {
    const seen = new Set();
    const merged = [];

    for (const raw of [...incoming, ...existing]) {
        const value = typeof raw === 'string' ? raw.trim() : '';
        if (!value || seen.has(value)) {
            continue;
        }
        seen.add(value);
        merged.push(value);
        if (merged.length >= MAX_HISTORY_ITEMS) {
            break;
        }
    }

    return merged;
}

function syncAllDatalists() {
    Object.entries(STORAGE_KEYS).forEach(([field, storageKey]) => {
        renderDatalist(DATALIST_IDS[field], loadHistoryList(storageKey));
    });
}

function recordSubmittedForm(form) {
    Object.entries(STORAGE_KEYS).forEach(([field, storageKey]) => {
        const inputs = form.querySelectorAll(`input[data-history-suggest="${field}"]`);
        const values = Array.from(inputs)
            .map((input) => input.value.trim())
            .filter(Boolean);

        if (values.length === 0) {
            return;
        }

        const updated = mergeUniqueValues(loadHistoryList(storageKey), values);
        saveHistoryList(storageKey, updated);
        renderDatalist(DATALIST_IDS[field], updated);
    });
}

if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', () => {
        syncAllDatalists();

        document.querySelectorAll('#create-shipment-form, #edit-shipment-form').forEach((form) => {
            form.addEventListener('submit', () => recordSubmittedForm(form));
        });
    });
}
