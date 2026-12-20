<div class="mx-auto max-w-xl space-y-4">
    <div>
        <h1 class="text-xl font-bold text-gray-900">Pemindai Voucher</h1>
        <p class="text-sm text-gray-500">Arahkan kamera ke QR pelanggan atau ketik kode manual.</p>
    </div>

    {{-- Kamera (dibiarkan oleh Livewire agar stream tidak terputus) --}}
    <div class="rounded-2xl bg-white p-4 shadow">
        <div wire:ignore>
            <div id="qr-reader" class="overflow-hidden rounded-xl bg-gray-100"></div>
            <p id="camera-status" class="mt-2 text-center text-sm text-gray-500">Kamera nonaktif</p>
            <button id="btn-camera" type="button"
                    class="mt-3 w-full rounded-xl bg-amber-600 px-4 py-3 font-semibold text-white hover:bg-amber-700">
                Aktifkan Kamera
            </button>
        </div>
    </div>

    {{-- Input manual --}}
    <form wire:submit="submitManual" class="rounded-2xl bg-white p-4 shadow">
        <label for="manualToken" class="mb-1 block text-sm font-medium text-gray-700">Kode voucher manual</label>
        <div class="flex gap-2">
            <input id="manualToken" type="text" wire:model="manualToken" autocomplete="off"
                   autocapitalize="characters" placeholder="Contoh: BKR-A-ACTIVE1"
                   class="w-full rounded-xl border border-gray-300 px-3 py-2 uppercase focus:border-amber-500 focus:ring-amber-500">
            <button type="submit"
                    class="rounded-xl bg-gray-900 px-4 py-2 font-semibold text-white hover:bg-gray-700">
                Cek
            </button>
        </div>
    </form>

    {{-- Indikator memverifikasi --}}
    <div wire:loading.flex wire:target="redeem,submitManual"
         class="items-center justify-center rounded-2xl bg-blue-50 p-3 text-sm font-medium text-blue-700">
        Memverifikasi voucher...
    </div>

    {{-- Kartu hasil --}}
    @if ($result)
        @if ($result['ok'])
            <div class="rounded-2xl bg-green-600 p-5 text-white shadow-lg" wire:key="result-ok">
                <div class="flex items-center gap-3">
                    <span class="text-4xl font-black">✓</span>
                    <div>
                        <p class="text-lg font-bold">VOUCHER VALID</p>
                        <p class="text-sm text-green-100">{{ $result['message'] }}</p>
                    </div>
                </div>

                <dl class="mt-4 space-y-2 rounded-xl bg-green-700/60 p-4 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-green-100">Roti / Kue</dt>
                        <dd class="text-right text-base font-bold">
                            {{ $result['detail']['product_name'] }} × {{ $result['detail']['quantity'] }}
                        </dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-green-100">Nilai</dt>
                        <dd class="font-semibold">Rp {{ number_format($result['detail']['amount'], 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-green-100">Pelanggan</dt>
                        <dd class="font-semibold">{{ $result['detail']['customer_name'] }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-green-100">No. Pesanan</dt>
                        <dd class="font-mono">{{ $result['detail']['order_code'] }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-green-100">Waktu</dt>
                        <dd>{{ $result['detail']['redeemed_at'] }}</dd>
                    </div>
                </dl>

                <button type="button" wire:click="resetResult"
                        class="mt-4 w-full rounded-xl bg-white px-4 py-3 font-bold text-green-700 hover:bg-green-50">
                    Scan Berikutnya
                </button>
            </div>
        @else
            <div class="rounded-2xl bg-red-600 p-5 text-white shadow-lg" wire:key="result-fail">
                <div class="flex items-center gap-3">
                    <span class="text-4xl font-black">✕</span>
                    <div>
                        <p class="text-lg font-bold">DITOLAK</p>
                        <p class="text-sm text-red-100">{{ $result['message'] }}</p>
                    </div>
                </div>
                <p class="mt-3 text-xs text-red-200">Kode: {{ $result['code'] }}</p>

                <button type="button" wire:click="resetResult"
                        class="mt-4 w-full rounded-xl bg-white px-4 py-3 font-bold text-red-700 hover:bg-red-50">
                    Scan Berikutnya
                </button>
            </div>
        @endif
    @endif
</div>

@assets
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
@endassets

@script
<script>
    const reader = new Html5Qrcode('qr-reader');
    const btn = document.getElementById('btn-camera');
    const status = document.getElementById('camera-status');
    let running = false;
    let locked = false;

    const onScan = (text) => {
        if (locked) return;
        locked = true; // kunci sampai kasir menekan "Scan Berikutnya"
        $wire.redeem(text);
    };

    const startCamera = async () => {
        try {
            await reader.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 240, height: 240 } },
                onScan,
                () => {}
            );
            running = true;
            btn.textContent = 'Matikan Kamera';
            status.textContent = 'Kamera aktif, arahkan ke QR';
        } catch (e) {
            status.textContent = 'Kamera tidak dapat diakses. Izinkan kamera (wajib HTTPS/localhost) atau gunakan input manual.';
        }
    };

    const stopCamera = async () => {
        try { await reader.stop(); } catch (e) {}
        running = false;
        btn.textContent = 'Aktifkan Kamera';
        status.textContent = 'Kamera nonaktif';
    };

    btn.addEventListener('click', () => (running ? stopCamera() : startCamera()));

    $wire.on('scanner-ready', () => { locked = false; });

    $wire.on('scan-result', (e) => {
        const data = Array.isArray(e) ? e[0] : e;
        if (navigator.vibrate) navigator.vibrate(data && data.ok ? 120 : [80, 60, 80]);
    });

    document.addEventListener('livewire:navigating', () => {
        if (running) reader.stop().catch(() => {});
    }, { once: true });
</script>
@endscript