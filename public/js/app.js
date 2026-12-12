document.addEventListener('DOMContentLoaded', () => {
    const formatRupiah = (amount) => `Rp${String(amount).replace(/\B(?=(\d{3})+(?!\d))/g, '.')}`;

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm || 'Lanjutkan tindakan ini?')) event.preventDefault();
        });
    });

    const stationSelect = document.getElementById('image_path');
    const imageUpload = document.getElementById('image_upload');
    const preview = document.getElementById('schedule-image-preview');
    if (stationSelect && preview) {
        stationSelect.addEventListener('change', () => {
            const source = stationSelect.selectedOptions[0]?.dataset.src;
            if (source && !imageUpload?.files?.length) preview.src = source;
        });
    }
    if (imageUpload && preview) {
        imageUpload.addEventListener('change', () => {
            const file = imageUpload.files?.[0];
            if (file && file.type.startsWith('image/')) preview.src = URL.createObjectURL(file);
        });
    }

    const farePanel = document.querySelector('.fare-panel[data-fares]');
    if (farePanel) {
        const fares = JSON.parse(farePanel.dataset.fares || '{}');
        const originSelect = document.getElementById('fare-calc-origin');
        const destSelect = document.getElementById('fare-calc-destination');
        const output = document.getElementById('fare-calc-output');
        const note = document.getElementById('fare-calc-note');

        const updatePublicFare = () => {
            const origin = originSelect?.value;
            const dest = destSelect?.value;
            if (!origin || !dest || !output || !note) return;

            if (origin === dest) {
                output.textContent = 'Rp0';
                note.textContent = 'Pilih stasiun awal dan tujuan yang berbeda.';
                return;
            }

            const amount = fares[origin]?.[dest];
            if (typeof amount === 'number' && amount > 0) {
                output.textContent = formatRupiah(amount);
                note.textContent = `Tarif resmi ${origin} → ${dest} · Pembayaran non-tunai (KUE, KMT, JakLingko, MyMRTJ).`;
            }
        };

        originSelect?.addEventListener('change', updatePublicFare);
        destSelect?.addEventListener('change', updatePublicFare);
        updatePublicFare();
    }

    const scheduleForm = document.querySelector('.schedule-form-panel[data-fares]');
    if (scheduleForm) {
        const fares = JSON.parse(scheduleForm.dataset.fares || '{}');
        const originInput = document.getElementById('origin_station');
        const destInput = document.getElementById('destination_station');
        const fareInput = document.getElementById('fare');
        const fareHelper = document.getElementById('fare-helper');

        if (fareInput && fareInput.value === '') {
            fareInput.dataset.autofilled = 'true';
        }

        fareInput?.addEventListener('input', () => {
            if (fareInput.value.trim() === '') {
                fareInput.dataset.autofilled = 'true';
            } else {
                delete fareInput.dataset.autofilled;
            }
        });

        const syncFormFare = () => {
            const origin = originInput?.value;
            const dest = destInput?.value;
            if (!origin || !dest || origin === dest) {
                if (fareHelper) fareHelper.textContent = 'Kosongkan untuk mengisi otomatis tarif normal resmi MRT Jakarta (Rp3.000–Rp14.000).';
                return;
            }

            const amount = fares[origin]?.[dest];
            if (typeof amount === 'number' && amount > 0) {
                if (fareInput && (fareInput.value === '' || fareInput.dataset.autofilled === 'true')) {
                    fareInput.value = String(amount);
                    fareInput.dataset.autofilled = 'true';
                }
                if (fareHelper) {
                    fareHelper.textContent = `Tarif resmi rute ${origin} → ${dest}: ${formatRupiah(amount)} (Pergub DKI Jakarta No. 34/2019).`;
                }
            }
        };

        originInput?.addEventListener('change', syncFormFare);
        destInput?.addEventListener('change', syncFormFare);
        syncFormFare();
    }
});
