<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script>
    window.initIndonesianDatePicker = function (el, onValueChange) {
        if (!el || typeof window.flatpickr !== 'function') {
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

        return window.flatpickr(el, options);
    };

    window.initIndonesianTimePicker = function (el, onValueChange) {
        if (!el || typeof window.flatpickr !== 'function') {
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

        return window.flatpickr(el, options);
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
