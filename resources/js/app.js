import Alpine from 'alpinejs';

window.Alpine = Alpine;
const openDialogs = new Set();

Alpine.store('theme', {
    dark: document.documentElement.classList.contains('dark'),
    toggle() {
        this.dark = !this.dark;
        document.documentElement.classList.toggle('dark', this.dark);
        try { localStorage.setItem('theme', this.dark ? 'dark' : 'light'); } catch {}
    },
});

Alpine.data('modalDialog', (name, initiallyOpen = false) => ({
    show: initiallyOpen,
    previousFocus: null,
    init() {
        this.$watch('show', (value) => this.sync(value));
        if (this.show) { this.sync(true); }
    },
    sync(value) {
        if (value) {
            this.previousFocus = document.activeElement;
            openDialogs.add(name);
            this.$nextTick(() => (this.focusables()[0] || this.$refs.panel).focus());
        } else {
            openDialogs.delete(name);
            this.previousFocus?.focus();
        }
        document.body.classList.toggle('overflow-y-hidden', openDialogs.size > 0);
    },
    focusables() {
        return [...this.$refs.panel.querySelectorAll('a[href], button, input:not([type="hidden"]), textarea, select, [tabindex]:not([tabindex="-1"])')]
            .filter((element) => !element.disabled && element.getClientRects().length);
    },
    trap(event) {
        if (!this.show) { return; }
        const elements = this.focusables();
        const first = elements[0];
        const last = elements[elements.length - 1];
        if (!first) { event.preventDefault(); this.$refs.panel.focus(); return; }
        if (event.shiftKey && (document.activeElement === first || !this.$refs.panel.contains(document.activeElement))) {
            event.preventDefault(); last.focus();
        } else if (!event.shiftKey && (document.activeElement === last || !this.$refs.panel.contains(document.activeElement))) {
            event.preventDefault(); first.focus();
        }
    },
    destroy() {
        openDialogs.delete(name);
        document.body.classList.toggle('overflow-y-hidden', openDialogs.size > 0);
    },
}));

Alpine.data('availabilityCalendar', (endpoint, initialMonth, rentalEndpoint, initialStartDate = '', initialEndDate = '') => ({
    month: initialMonth,
    days: [],
    loading: false,
    errorMessage: '',
    startDate: initialStartDate,
    endDate: initialEndDate,
    get monthLabel() {
        const [year, month] = this.month.split('-').map(Number);
        return new Intl.DateTimeFormat('id-ID', { month: 'long', year: 'numeric' })
            .format(new Date(year, month - 1, 1));
    },
    get weeks() {
        const [year, month] = this.month.split('-').map(Number);
        const leadingDays = (new Date(year, month - 1, 1).getDay() + 6) % 7;
        const cells = [...Array(leadingDays).fill(null), ...this.days];
        const trailingDays = (7 - (cells.length % 7)) % 7;
        const paddedCells = [...cells, ...Array(trailingDays).fill(null)];

        return Array.from({ length: paddedCells.length / 7 }, (_, index) => paddedCells.slice(index * 7, index * 7 + 7));
    },
    get isCurrentMonth() {
        const now = new Date();
        return this.month <= `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}`;
    },
    get rentalUrl() {
        if (!this.startDate || !this.endDate) {
            return '';
        }

        const url = new URL(rentalEndpoint, window.location.origin);
        url.searchParams.set('start_date', this.startDate);
        url.searchParams.set('end_date', this.endDate);

        return `${url.pathname}${url.search}`;
    },
    get selectionMessage() {
        if (!this.startDate) {
            return 'Pilih tanggal ambil, lalu tanggal kembali.';
        }

        if (!this.endDate) {
            return `Tanggal ambil ${this.startDate}. Pilih tanggal kembali.`;
        }

        return `Rentang terpilih: ${this.startDate} sampai ${this.endDate}.`;
    },
    isDateSelected(date) {
        if (!this.startDate) {
            return false;
        }

        return this.endDate
            ? date >= this.startDate && date <= this.endDate
            : date === this.startDate;
    },
    selectDate(date) {
        const day = this.days.find((entry) => entry.date === date);

        if (!day || this.isPastDate(date) || day.available_stock === 0) {
            return;
        }

        if (!this.startDate || this.endDate || date < this.startDate) {
            this.startDate = date;
            this.endDate = '';
            return;
        }

        this.endDate = date;
    },
    isPastDate(date) {
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        return new Date(`${date}T00:00:00`) < today;
    },
    async init() {
        await this.load();
    },
    async changeMonth(offset) {
        const [year, month] = this.month.split('-').map(Number);
        const nextMonth = new Date(year, month - 1 + offset, 1);
        this.month = `${nextMonth.getFullYear()}-${String(nextMonth.getMonth() + 1).padStart(2, '0')}`;
        await this.load();
    },
    async load() {
        const requestedMonth = this.month;
        this.loading = true;
        this.errorMessage = '';

        try {
            const url = new URL(endpoint, window.location.origin);
            url.searchParams.set('month', requestedMonth);
            const response = await fetch(url, { headers: { Accept: 'application/json' } });

            if (!response.ok) {
                throw new Error('Availability request failed.');
            }

            const result = await response.json();
            if (!Array.isArray(result.days)) {
                throw new Error('Availability response is invalid.');
            }

            if (this.month !== requestedMonth) {
                return;
            }

            this.days = result.days;
        } catch {
            if (this.month === requestedMonth) {
                this.days = [];
                this.errorMessage = 'Ketersediaan belum dapat dimuat. Periksa koneksi, lalu coba lagi.';
            }
        } finally {
            if (this.month === requestedMonth) {
                this.loading = false;
            }
        }
    },
}));

Alpine.data('qrScanner', () => ({
    code: '',
    cameraError: '',
    cameraActive: false,
    cameraStarting: false,
    cameraRequest: 0,
    stream: null,
    detector: null,
    frameRequest: null,
    init() {
        this.code = this.$refs.scanForm.querySelector('[name="code"]')?.value ?? '';
    },
    async startCamera() {
        if (this.cameraStarting || this.cameraActive) {
            return;
        }

        this.cameraError = '';

        if (!window.BarcodeDetector || !navigator.mediaDevices?.getUserMedia) {
            this.cameraError = 'Pemindaian kamera tidak didukung browser ini. Gunakan input kode manual.';
            return;
        }

        const request = ++this.cameraRequest;
        this.cameraStarting = true;

        try {
            this.detector = new window.BarcodeDetector({ formats: ['qr_code'] });
            const stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: 'environment' } },
                audio: false,
            });

            if (request !== this.cameraRequest) {
                for (const track of stream.getTracks()) {
                    track.stop();
                }
                return;
            }

            this.stream = stream;
            this.$refs.video.srcObject = stream;
            await this.$refs.video.play();

            if (request !== this.cameraRequest) {
                return;
            }

            this.cameraActive = true;
            this.detectFrame();
        } catch {
            if (request === this.cameraRequest) {
                this.stopCamera();
                this.cameraError = 'Kamera belum bisa dibuka. Periksa izin kamera atau gunakan input kode manual.';
            }
        } finally {
            if (request === this.cameraRequest) {
                this.cameraStarting = false;
            }
        }
    },
    async detectFrame() {
        if (!this.cameraActive || !this.detector || !this.$refs.video) {
            return;
        }

        const request = this.cameraRequest;

        try {
            const codes = await this.detector.detect(this.$refs.video);

            if (request !== this.cameraRequest || !this.cameraActive) {
                return;
            }

            const code = codes[0]?.rawValue?.trim();

            if (code) {
                this.code = code;
                this.stopCamera();
                await this.$nextTick();
                this.$refs.scanForm.requestSubmit();
                return;
            }
        } catch {
            if (request === this.cameraRequest) {
                this.stopCamera();
                this.cameraError = 'Pemindaian kamera gagal. Gunakan input kode manual.';
            }
            return;
        }

        this.frameRequest = requestAnimationFrame(() => this.detectFrame());
    },
    stopCamera() {
        this.cameraRequest++;
        this.cameraActive = false;
        this.cameraStarting = false;

        if (this.frameRequest) {
            cancelAnimationFrame(this.frameRequest);
            this.frameRequest = null;
        }

        for (const track of this.stream?.getTracks() ?? []) {
            track.stop();
        }

        this.stream = null;
        this.detector = null;

        if (this.$refs.video) {
            this.$refs.video.srcObject = null;
        }
    },
    destroy() {
        this.stopCamera();
    },
}));

Alpine.start();
