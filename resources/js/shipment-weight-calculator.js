export function roundOneDecimal(value) {
    return Math.round(value * 10 + 1e-9) / 10;
}

export function formatWeight1Decimal(value) {
    if (value === null || value === undefined || String(value).trim() === '') {
        return null;
    }

    const parsed = Number(value);
    if (!Number.isFinite(parsed)) {
        return null;
    }

    return roundOneDecimal(parsed).toFixed(1);
}

export function parsePositiveFloat(value) {
    if (value === null || value === undefined || String(value).trim() === '') {
        return null;
    }

    const parsed = Number(value);
    return Number.isFinite(parsed) && parsed > 0 ? parsed : null;
}

export function parseNonNegativeFloat(value) {
    if (value === null || value === undefined || String(value).trim() === '') {
        return null;
    }

    const parsed = Number(value);
    return Number.isFinite(parsed) && parsed >= 0 ? parsed : null;
}

export function formatDimensionDisplay(lengthCm, widthCm, heightCm) {
    const l = parsePositiveFloat(lengthCm);
    const w = parsePositiveFloat(widthCm);
    const h = parsePositiveFloat(heightCm);

    if (l === null || w === null || h === null) {
        return '-';
    }

    const formatSide = (side) => Number(side.toFixed(2)).toString();

    return `${formatSide(l)}×${formatSide(w)}×${formatSide(h)} cm`;
}

export function extractDimensionLines(dimensions = []) {
    if (!Array.isArray(dimensions) || dimensions.length === 0) {
        return [];
    }

    const lines = [];
    for (const row of dimensions) {
        if (!row) {
            continue;
        }
        const formatted = formatDimensionDisplay(row.length_cm, row.width_cm, row.height_cm);
        if (formatted !== '-') {
            lines.push(formatted);
        }
    }

    return lines;
}

export function formatDimensionsList(dimensions = []) {
    const lines = extractDimensionLines(dimensions);

    return lines.length > 0 ? lines.join('\n') : '-';
}

export function getDimensionLinesFromForm(form) {
    if (!form) {
        return [];
    }

    const rows = form.querySelectorAll('[data-dimension-row]');
    if (rows.length > 0) {
        const list = Array.from(rows).map((row) => ({
            length_cm: row.querySelector('[data-dim-side="length"]')?.value ?? '',
            width_cm: row.querySelector('[data-dim-side="width"]')?.value ?? '',
            height_cm: row.querySelector('[data-dim-side="height"]')?.value ?? '',
        }));

        return extractDimensionLines(list);
    }

    const single = formatDimensionDisplay(
        readFormInput(form, 'length_cm'),
        readFormInput(form, 'width_cm'),
        readFormInput(form, 'height_cm')
    );

    return single !== '-' ? [single] : [];
}

export function formatDimensionsFromForm(form) {
    const lines = getDimensionLinesFromForm(form);

    return lines.length > 0 ? lines.join('\n') : '-';
}

export function calculateShipmentWeights({ volumeWeight = null } = {}) {
    const volume = parseNonNegativeFloat(volumeWeight);

    return {
        volume_weight: volume,
        chargeable_weight: volume !== null ? roundOneDecimal(volume) : null,
        chargeable_source: volume !== null ? 'volume' : null,
    };
}

export function readFormInput(form, name) {
    if (!form) {
        return '';
    }

    const elements = form.querySelectorAll(`[name="${CSS.escape(name)}"]`);
    if (!elements.length) {
        return '';
    }

    for (const el of elements) {
        if (el.disabled) {
            continue;
        }
        return el.value ?? '';
    }

    return elements[0].value ?? '';
}

export function updateShipmentFormWeightUI(form) {
    const result = calculateShipmentWeights({
        volumeWeight: readFormInput(form, 'volume_weight'),
    });

    if (!form) {
        return result;
    }

    const chargeableValueEl = form.querySelector('[data-chargeable-weight-value]');
    if (chargeableValueEl) {
        chargeableValueEl.textContent = result.chargeable_weight !== null
            ? result.chargeable_weight.toFixed(1)
            : '-';
    }

    const sourceLabelEl = form.querySelector('[data-chargeable-source-label]');
    if (sourceLabelEl) {
        if (result.chargeable_source === 'volume') {
            sourceLabelEl.textContent = 'Mengikuti Volume Weight';
            sourceLabelEl.classList.remove('hidden');
        } else {
            sourceLabelEl.textContent = '';
            sourceLabelEl.classList.add('hidden');
        }
    }

    return result;
}

const WEIGHT_RECALC_FIELDS = new Set(['volume_weight']);

if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-dimensions-container]').forEach((container) => {
            const rowsWrap = container.querySelector('[data-dimension-rows]');
            const template = container.querySelector('[data-dimension-row-template]');
            if (!rowsWrap || !template) {
                return;
            }

            container.addEventListener('click', (event) => {
                const addBtn = event.target.closest('[data-add-dimension-row]');
                if (addBtn) {
                    const nextIndex = parseInt(container.dataset.nextIndex || String(rowsWrap.children.length), 10);
                    const templateRow = template.content?.firstElementChild;
                    const newRow = templateRow ? templateRow.cloneNode(true) : null;

                    if (newRow) {
                        newRow.dataset.rowIndex = String(nextIndex);
                        newRow.querySelectorAll('input[name]').forEach((input) => {
                            input.name = input.name.replace('__INDEX__', String(nextIndex));
                        });
                        rowsWrap.appendChild(newRow);
                        container.dataset.nextIndex = String(nextIndex + 1);
                        newRow.querySelector('[data-dim-side="length"]')?.focus();
                    }
                    return;
                }

                const removeBtn = event.target.closest('[data-remove-dimension-row]');
                if (removeBtn) {
                    const row = removeBtn.closest('[data-dimension-row]');
                    if (row && rowsWrap.querySelectorAll('[data-dimension-row]').length > 1) {
                        row.remove();
                    }
                }
            });
        });

        document.querySelectorAll('form[data-shipment-weight-form]').forEach((form) => {
            updateShipmentFormWeightUI(form);

            const handleEvent = (event) => {
                const target = event.target;
                if (target && WEIGHT_RECALC_FIELDS.has(target.getAttribute('name'))) {
                    updateShipmentFormWeightUI(form);
                }
            };

            form.addEventListener('input', handleEvent);
            form.addEventListener('change', handleEvent);
        });
    });
}
