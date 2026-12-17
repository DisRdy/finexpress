import { toBlob } from 'html-to-image';
import { renderReceiptQRCodes } from './receipt-qr';
import {
    formatWeight1Decimal,
    getDimensionLinesFromForm,
    readFormInput,
    updateShipmentFormWeightUI,
} from './shipment-weight-calculator';

const INDONESIAN_MONTHS = {
    1: 'Jan',
    2: 'Feb',
    3: 'Mar',
    4: 'Apr',
    5: 'Mei',
    6: 'Jun',
    7: 'Jul',
    8: 'Agu',
    9: 'Sep',
    10: 'Okt',
    11: 'Nov',
    12: 'Des',
};

let activeToastTimer = null;

function safeText(value) {
    if (value === null || value === undefined) {
        return '-';
    }
    const trimmed = String(value).trim();
    if (trimmed === '' || trimmed.toLowerCase() === 'null' || trimmed.toLowerCase() === 'undefined') {
        return '-';
    }
    return trimmed;
}

function formatCity(city, code = null) {
    const cityText = safeText(city);
    if (cityText === '-') {
        return '-';
    }
    const cityUpper = cityText.toUpperCase();
    const codeText = safeText(code);
    if (codeText !== '-') {
        return `${cityUpper} (${codeText.toUpperCase()})`;
    }
    return cityUpper;
}

function formatPickupDateTime(rawDate, rawTime) {
    const dateText = safeText(rawDate);
    const timeText = safeText(rawTime);

    let formattedDate = '';
    if (dateText !== '-') {
        const isoMatch = dateText.match(/^(\d{4})-(\d{2})-(\d{2})/);
        if (isoMatch) {
            const year = isoMatch[1];
            const month = parseInt(isoMatch[2], 10);
            const day = parseInt(isoMatch[3], 10);
            const monthName = INDONESIAN_MONTHS[month] || isoMatch[2];
            formattedDate = `${day} ${monthName} ${year}`;
        } else {
            formattedDate = dateText;
        }
    }

    let formattedTime = '';
    if (timeText !== '-') {
        const cleanTime = timeText.replace(/\s*(WITA|WIB|WIT)\s*$/i, '').trim();
        const normalizedTime = /^\d{1,2}:\d{2}(:\d{2})?$/.test(cleanTime)
            ? cleanTime.slice(0, 5)
            : cleanTime;
        if (normalizedTime !== '') {
            formattedTime = `${normalizedTime} WITA`;
        }
    }

    if (formattedDate !== '' && formattedTime !== '') {
        return `${formattedDate}, ${formattedTime}`;
    }
    if (formattedDate !== '') {
        return formattedDate;
    }
    if (formattedTime !== '') {
        return formattedTime;
    }
    return '-';
}

function normalizeTrackingKey(trackingNumber) {
    return String(trackingNumber || '')
        .replace(/[^A-Za-z0-9]/g, '')
        .toUpperCase();
}

function buildTrackingUrl(baseUrl, trackingNumber) {
    const cleanBase = String(baseUrl || `${window.location.origin}/tracking`).replace(/\/+$/, '');
    const trackingKey = normalizeTrackingKey(trackingNumber === '-' ? '' : trackingNumber);
    return trackingKey !== '' ? `${cleanBase}?resi=${encodeURIComponent(trackingKey)}` : cleanBase;
}

function buildReceiptFilename(trackingNumber) {
    const cleanKey = normalizeTrackingKey(trackingNumber);
    return `Resi-${cleanKey || 'FIN'}.png`;
}

function showToast(message, variant = 'success', durationMs = 4000) {
    if (activeToastTimer) {
        clearTimeout(activeToastTimer);
        activeToastTimer = null;
    }

    const existing = document.getElementById('receipt-action-toast');
    if (existing) {
        existing.remove();
    }

    const toast = document.createElement('div');
    toast.id = 'receipt-action-toast';
    const bgClass = variant === 'error' ? 'bg-fin-red' : 'bg-fin-navy';
    toast.className = `fixed top-6 right-6 z-50 max-w-sm rounded-xl ${bgClass} text-white px-5 py-3.5 shadow-xl border border-white/10 flex items-center gap-3`;

    const text = document.createElement('p');
    text.className = 'text-sm font-semibold';
    text.textContent = message;

    toast.appendChild(text);
    document.body.appendChild(toast);

    activeToastTimer = setTimeout(() => {
        toast.remove();
        activeToastTimer = null;
    }, durationMs);
}

async function copyTextWithFallback(text) {
    if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function' && window.isSecureContext) {
        try {
            await navigator.clipboard.writeText(text);
            return true;
        } catch {
            // Fall through to execCommand fallback
        }
    }

    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.setAttribute('readonly', '');
    textarea.style.position = 'fixed';
    textarea.style.left = '-99999px';
    textarea.style.top = '0';
    document.body.appendChild(textarea);
    textarea.select();
    textarea.setSelectionRange(0, textarea.value.length);

    let copied = false;
    try {
        copied = document.execCommand('copy');
    } catch {
        copied = false;
    } finally {
        textarea.remove();
    }

    return copied;
}

function temporarilyShowCheckIcon(button) {
    const copyIcon = button.querySelector('[data-copy-icon]');
    const checkIcon = button.querySelector('[data-check-icon]');
    if (!copyIcon || !checkIcon) {
        return;
    }

    copyIcon.classList.add('hidden');
    checkIcon.classList.remove('hidden');

    if (button._copyTimer) {
        clearTimeout(button._copyTimer);
    }
    button._copyTimer = setTimeout(() => {
        checkIcon.classList.add('hidden');
        copyIcon.classList.remove('hidden');
    }, 2000);
}

function downloadObjectUrl(objectUrl, filename) {
    const link = document.createElement('a');
    link.href = objectUrl;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    link.remove();
}

async function copyReceiptAndTextToClipboard(blob, text) {
    if (
        blob
        && navigator.clipboard
        && typeof navigator.clipboard.write === 'function'
        && typeof window.ClipboardItem === 'function'
        && window.isSecureContext
    ) {
        try {
            const textBlob = new Blob([text], { type: 'text/plain' });
            await navigator.clipboard.write([
                new window.ClipboardItem({
                    'image/png': blob,
                    'text/plain': textBlob,
                }),
            ]);

            return { image: true, text: true };
        } catch {
            try {
                await navigator.clipboard.write([new window.ClipboardItem({ 'image/png': blob })]);

                return { image: true, text: false };
            } catch {
                // Fall through to text-only clipboard fallback
            }
        }
    }

    const textCopied = await copyTextWithFallback(text);

    return { image: false, text: textCopied };
}

async function waitForReceiptImages(receiptEl) {
    const images = Array.from(receiptEl.querySelectorAll('img'));
    await Promise.all(
        images.map(async (img) => {
            if (!img.getAttribute('src')) {
                return;
            }
            if (!img.complete) {
                await new Promise((resolve) => {
                    img.addEventListener('load', resolve, { once: true });
                    img.addEventListener('error', resolve, { once: true });
                });
            }
            if (typeof img.decode === 'function') {
                try {
                    await img.decode();
                } catch {
                    // Ignore decode errors on already-loaded SVG/data URLs
                }
            }
        })
    );
}

function syncReceiptWithForm(form, receiptEl) {
    const setField = (fieldName, value) => {
        const el = receiptEl.querySelector(`[data-receipt-field="${fieldName}"]`);
        if (el) {
            el.textContent = value;
        }
    };

    const trackingNumber = safeText(readFormInput(form, 'tracking_number'));
    setField('tracking_number', trackingNumber);

    const calc = updateShipmentFormWeightUI(form);

    const chargeableDec = formatWeight1Decimal(calc.chargeable_weight);
    setField('chargeable_weight', chargeableDec ?? '-');

    const rawActualWeight = readFormInput(form, 'weight') || readFormInput(form, 'actual_weight');
    const actualDec = formatWeight1Decimal(rawActualWeight);
    setField('actual_weight', actualDec !== null ? `${actualDec} KG` : '-');

    const volumeDec = formatWeight1Decimal(calc.volume_weight);
    setField('volume_weight', volumeDec !== null ? `${volumeDec} KG` : '-');

    setField('origin', formatCity(readFormInput(form, 'sender_city'), readFormInput(form, 'origin_code')));
    setField('destination', formatCity(readFormInput(form, 'receiver_city'), readFormInput(form, 'destination_code')));

    setField('sender_name', safeText(readFormInput(form, 'sender_name')));
    setField('sender_contact_name', safeText(readFormInput(form, 'sender_contact_name')));
    setField('sender_address', safeText(readFormInput(form, 'sender_address')));
    setField('sender_phone', safeText(readFormInput(form, 'sender_phone')));

    setField('receiver_name', safeText(readFormInput(form, 'receiver_name')));
    setField('receiver_contact_person', safeText(readFormInput(form, 'receiver_contact_person')));
    setField('receiver_address', safeText(readFormInput(form, 'receiver_address')));
    setField('receiver_phone', safeText(readFormInput(form, 'receiver_phone')));

    setField('pickup_datetime', formatPickupDateTime(
        readFormInput(form, 'pickup_date'),
        readFormInput(form, 'pickup_time')
    ));
    setField('type_of_shipment', safeText(readFormInput(form, 'type_of_shipment')));
    setField('service_type', safeText(readFormInput(form, 'service_type')));
    setField('package_description', safeText(readFormInput(form, 'package_description')));

    const rawQty = readFormInput(form, 'quantity');
    const parsedQty = parseInt(String(rawQty).trim(), 10);
    setField('quantity', Number.isFinite(parsedQty) && parsedQty > 0 ? `${parsedQty} Koli` : '-');

    const dimLines = getDimensionLinesFromForm(form);
    const dimEl = receiptEl.querySelector('[data-receipt-field="dimension"]');
    if (dimEl) {
        dimEl.replaceChildren();
        if (dimLines.length > 1) {
            dimEl.classList.add('is-multi');
            dimLines.forEach((line) => {
                const item = document.createElement('span');
                item.className = 'dim-item';
                item.textContent = line;
                dimEl.appendChild(item);
            });
        } else {
            dimEl.classList.remove('is-multi');
            dimEl.textContent = dimLines.length === 1 ? dimLines[0] : '-';
        }
    }

    const baseUrl = receiptEl.getAttribute('data-tracking-base-url') || `${window.location.origin}/tracking`;
    const qrUrl = buildTrackingUrl(baseUrl, trackingNumber);

    const qrImg = receiptEl.querySelector('.receipt-qr-img');
    if (qrImg) {
        qrImg.setAttribute('data-qr-url', qrUrl);
        qrImg.dataset.qrRenderedUrl = '';
    }

    return { trackingNumber, trackingUrl: qrUrl };
}

document.addEventListener('DOMContentLoaded', () => {
    const state = {
        blob: null,
        objectUrl: null,
        trackingNumber: '',
        trackingUrl: '',
    };

    const previewWrapper = document.querySelector('[data-receipt-preview-wrapper]');
    const previewImg = document.querySelector('[data-receipt-preview-img]');
    const downloadBtn = document.querySelector('[data-download-receipt-btn]');
    const previewCopyBtn = document.querySelector('[data-preview-copy-btn]');
    const shareBtn = document.querySelector('[data-share-receipt-btn]');
    const hideBtn = document.querySelector('[data-hide-receipt-btn]');

    const revokePreviousObjectUrl = () => {
        if (state.objectUrl) {
            URL.revokeObjectURL(state.objectUrl);
            state.objectUrl = null;
        }
    };

    window.addEventListener('beforeunload', revokePreviousObjectUrl);

    const setActionButtonsEnabled = (enabled) => {
        [downloadBtn, previewCopyBtn, shareBtn, hideBtn].forEach((btn) => {
            if (!btn) {
                return;
            }
            btn.disabled = !enabled;
            btn.classList.toggle('opacity-50', !enabled);
            btn.classList.toggle('cursor-not-allowed', !enabled);
        });
    };

    // Header / Shipment Information copy buttons
    document.querySelectorAll('[data-copy-tracking-btn]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            if (btn.disabled) {
                return;
            }
            const url = btn.getAttribute('data-copy-url');
            if (!url) {
                return;
            }
            const copied = await copyTextWithFallback(url);
            if (copied) {
                temporarilyShowCheckIcon(btn);
                showToast('Link tracking disalin', 'success');
            } else {
                showToast('Gagal menyalin link tracking.', 'error');
            }
        });
    });

    // Generate Resi button
    document.querySelectorAll('[data-generate-receipt-btn]').forEach((button) => {
        button.addEventListener('click', async () => {
            if (button.disabled) {
                return;
            }

            const formSelector = button.getAttribute('data-form-target');
            const form = formSelector ? document.querySelector(formSelector) : button.closest('form');
            const templateId = button.getAttribute('data-receipt-template') || 'offscreen-shipment-receipt';
            const container = document.getElementById(templateId);
            const receiptEl = container ? container.querySelector('.fin-receipt-a6') : null;

            const trackingNumber = safeText(readFormInput(form, 'tracking_number'));
            if (trackingNumber === '-') {
                showToast('Simpan shipment dulu untuk membuat nomor resi.', 'error');
                return;
            }

            if (!receiptEl || !previewWrapper || !previewImg) {
                showToast('Template resi tidak ditemukan.', 'error');
                return;
            }

            const labelEl = button.querySelector('[data-btn-label]');
            const spinnerEl = button.querySelector('[data-btn-spinner]');
            const iconEl = button.querySelector('[data-btn-icon]');
            const originalLabel = labelEl ? labelEl.textContent : 'Generate Resi';

            button.disabled = true;
            button.classList.add('opacity-75', 'cursor-wait');
            if (labelEl) labelEl.textContent = 'Generating...';
            if (spinnerEl) spinnerEl.classList.remove('hidden');
            if (iconEl) iconEl.classList.add('hidden');

            try {
                const synced = syncReceiptWithForm(form, receiptEl);
                await renderReceiptQRCodes(receiptEl);
                await document.fonts.ready;
                await waitForReceiptImages(receiptEl);

                const blob = await toBlob(receiptEl, {
                    pixelRatio: 4,
                    backgroundColor: '#FFFFFF',
                });

                if (!blob) {
                    throw new Error('Blob output is empty');
                }

                revokePreviousObjectUrl();

                const nextObjectUrl = URL.createObjectURL(blob);
                state.blob = blob;
                state.objectUrl = nextObjectUrl;
                state.trackingNumber = synced.trackingNumber;
                state.trackingUrl = synced.trackingUrl;

                previewImg.src = nextObjectUrl;
                previewImg.alt = `Foto Resi ${synced.trackingNumber}`;
                previewWrapper.classList.remove('hidden');
                setActionButtonsEnabled(true);
            } catch (error) {
                console.error('Failed to generate receipt PNG:', error);
                showToast('Gagal membuat gambar resi. Silakan coba lagi.', 'error');
            } finally {
                button.disabled = false;
                button.classList.remove('opacity-75', 'cursor-wait');
                if (labelEl) labelEl.textContent = originalLabel;
                if (spinnerEl) spinnerEl.classList.add('hidden');
                if (iconEl) iconEl.classList.remove('hidden');
            }
        });
    });

    // 1. Download Resi
    if (downloadBtn) {
        downloadBtn.addEventListener('click', () => {
            if (downloadBtn.disabled || !state.objectUrl) {
                return;
            }
            const filename = buildReceiptFilename(state.trackingNumber);
            downloadObjectUrl(state.objectUrl, filename);
        });
    }

    // 2. Copy Link Tracking (below preview)
    if (previewCopyBtn) {
        previewCopyBtn.addEventListener('click', async () => {
            if (previewCopyBtn.disabled) {
                return;
            }
            const url = state.trackingUrl || previewCopyBtn.getAttribute('data-static-tracking-url');
            if (!url) {
                return;
            }
            const copied = await copyTextWithFallback(url);
            if (copied) {
                temporarilyShowCheckIcon(previewCopyBtn);
                showToast('Link tracking disalin', 'success');
            } else {
                showToast('Gagal menyalin link tracking.', 'error');
            }
        });
    }

    // 3. Copy Share (copy receipt PNG + tracking text to clipboard for manual paste in WhatsApp)
    if (shareBtn) {
        shareBtn.addEventListener('click', async () => {
            if (shareBtn.disabled || !state.blob) {
                return;
            }

            const trackingUrl = state.trackingUrl || shareBtn.getAttribute('data-static-tracking-url') || '';
            const shareText = `Resi FIN Express\nNo. Resi: ${state.trackingNumber}\nLacak pengiriman: ${trackingUrl}`;
            const result = await copyReceiptAndTextToClipboard(state.blob, shareText);

            if (result.image && result.text) {
                temporarilyShowCheckIcon(shareBtn);
                showToast('Gambar resi & teks tracking disalin. Buka WhatsApp lalu tekan Ctrl+V.', 'success', 5000);
            } else if (result.image) {
                temporarilyShowCheckIcon(shareBtn);
                showToast('Gambar resi disalin (teks tidak didukung browser, gunakan Copy Link jika perlu).', 'success', 5000);
            } else if (result.text) {
                temporarilyShowCheckIcon(shareBtn);
                showToast('Browser tidak mendukung salin gambar langsung; hanya teks tracking yang disalin.', 'success', 5000);
            } else {
                showToast('Gagal menyalin resi ke clipboard. Gunakan tombol Download Resi & Copy Link.', 'error', 5000);
            }
        });
    }

    // 4. Hide Resi preview
    if (hideBtn) {
        hideBtn.addEventListener('click', () => {
            if (hideBtn.disabled || !previewWrapper) {
                return;
            }
            previewWrapper.classList.add('hidden');
        });
    }
});
