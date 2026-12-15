<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script>
    window.formatDigitsWithSeparators = function (rawValue, groupSizes, separator) {
        const maxDigits = groupSizes.reduce((sum, size) => sum + size, 0);
        const digits = String(rawValue || '').replace(/\D/g, '').slice(0, maxDigits);
        if (digits === '') {
            return '';
        }

        const parts = [];
        let cursor = 0;
        for (const size of groupSizes) {
            if (cursor >= digits.length) {
                break;
            }
            parts.push(digits.slice(cursor, cursor + size));
            cursor += size;
        }

        return parts.join(separator);
    };

    window.attachAutoSeparatorMask = function (inputEl, groupSizes, separator, onFormatted) {
        if (!inputEl || inputEl.dataset.autoSeparatorBound === '1') {
            return;
        }
        inputEl.dataset.autoSeparatorBound = '1';

        inputEl.addEventListener('input', () => {
            if (inputEl.dataset.maskSyncing === '1') {
                return;
            }

            const raw = inputEl.value;
            const caretPos = typeof inputEl.selectionStart === 'number' ? inputEl.selectionStart : raw.length;
            const digitsBeforeCaret = raw.slice(0, caretPos).replace(/\D/g, '').length;

            const formatted = window.formatDigitsWithSeparators(raw, groupSizes, separator);
            if (formatted !== raw) {
                inputEl.dataset.maskSyncing = '1';
                inputEl.value = formatted;

                if (typeof inputEl.setSelectionRange === 'function') {
                    let seenDigits = 0;
                    let nextCaret = formatted.length;
                    if (digitsBeforeCaret === 0) {
                        nextCaret = 0;
                    } else {
                        for (let i = 0; i < formatted.length; i++) {
                            if (/\d/.test(formatted[i])) {
                                seenDigits++;
                            }
                            if (seenDigits === digitsBeforeCaret) {
                                nextCaret = i + 1;
                                break;
                            }
                        }
                    }
                    inputEl.setSelectionRange(nextCaret, nextCaret);
                }

                inputEl.dataset.maskSyncing = '0';
            }

            if (typeof onFormatted === 'function') {
                onFormatted(formatted);
            }
        });
    };

    window.initIndonesianDatePicker = function (el, onValueChange) {
        if (!el) {
            return null;
        }
        if (typeof window.flatpickr !== 'function') {
            el.setAttribute('maxlength', '10');
            el.setAttribute('inputmode', 'numeric');
            window.attachAutoSeparatorMask(el, [2, 2, 4], '/', (formatted) => {
                if (typeof onValueChange === 'function') {
                    onValueChange(formatted);
                }
            });
            return null;
        }
        if (el._flatpickr) {
            return el._flatpickr;
        }

        const options = {
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'd/m/Y',
            allowInput: true,
            locale: window.flatpickr?.l10ns?.id ? 'id' : 'default',
        };

        if (typeof onValueChange === 'function') {
            options.onChange = (_selectedDates, dateStr) => onValueChange(dateStr);
        }

        const fp = window.flatpickr(el, options);

        if (fp && fp.altInput) {
            fp.altInput.setAttribute('maxlength', '10');
            fp.altInput.setAttribute('inputmode', 'numeric');

            window.attachAutoSeparatorMask(fp.altInput, [2, 2, 4], '/', (formatted) => {
                const match = formatted.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
                if (!match) {
                    return;
                }
                const day = parseInt(match[1], 10);
                const month = parseInt(match[2], 10);
                const year = parseInt(match[3], 10);
                const candidate = new Date(year, month - 1, day);
                const isValidDate = candidate.getFullYear() === year
                    && candidate.getMonth() === month - 1
                    && candidate.getDate() === day;

                if (isValidDate) {
                    const isoDate = `${match[3]}-${match[2]}-${match[1]}`;
                    const caret = fp.altInput.selectionStart;
                    fp.altInput.dataset.maskSyncing = '1';
                    fp.setDate(isoDate, false, 'Y-m-d');
                    if (document.activeElement === fp.altInput && typeof caret === 'number' && typeof fp.altInput.setSelectionRange === 'function') {
                        fp.altInput.setSelectionRange(caret, caret);
                    }
                    fp.altInput.dataset.maskSyncing = '0';
                    if (typeof onValueChange === 'function') {
                        onValueChange(isoDate);
                    }
                }
            });
        }

        return fp;
    };

    window.initIndonesianTimePicker = function (el, onValueChange) {
        if (!el) {
            return null;
        }

        el.setAttribute('inputmode', 'numeric');
        el.setAttribute('maxlength', '5');

        if (typeof window.flatpickr !== 'function') {
            window.attachAutoSeparatorMask(el, [2, 2], ':', (formatted) => {
                if (typeof onValueChange === 'function') {
                    onValueChange(formatted);
                }
            });
            return null;
        }
        if (el._flatpickr) {
            return el._flatpickr;
        }

        const options = {
            enableTime: true,
            noCalendar: true,
            dateFormat: 'H:i',
            time_24hr: true,
            allowInput: true,
            locale: window.flatpickr?.l10ns?.id ? 'id' : 'default',
        };

        if (typeof onValueChange === 'function') {
            options.onChange = (_selectedDates, timeStr) => onValueChange(timeStr);
            options.onValueUpdate = (_selectedDates, timeStr) => onValueChange(timeStr);
        }

        const fp = window.flatpickr(el, options);

        window.attachAutoSeparatorMask(el, [2, 2], ':', (formatted) => {
            if (typeof onValueChange === 'function') {
                onValueChange(formatted);
            }

            const match = formatted.match(/^([01]\d|2[0-3]):([0-5]\d)$/);
            if (match && fp) {
                const caret = el.selectionStart;
                el.dataset.maskSyncing = '1';
                fp.setDate(formatted, false, 'H:i');
                if (document.activeElement === el && typeof caret === 'number' && typeof el.setSelectionRange === 'function') {
                    el.setSelectionRange(caret, caret);
                }
                el.dataset.maskSyncing = '0';
                if (typeof onValueChange === 'function') {
                    onValueChange(formatted);
                }
            }
        });

        return fp;
    };

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.js-date-filter, .js-date-indo, #pickup_date, [data-indo-date-dynamic]').forEach((el) => {
            window.initIndonesianDatePicker(el);
        });
        document.querySelectorAll('.js-time-24hr, #pickup_time').forEach((el) => {
            window.initIndonesianTimePicker(el);
        });
    });
</script>
