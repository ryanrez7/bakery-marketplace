<div class="mx-auto max-w-2xl space-y-4">
    <h1 class="text-xl font-bold text-gray-900">Profil Toko</h1>

    @if ($notice)
        <div class="rounded-xl bg-green-100 p-3 text-sm text-green-700">{{ $notice }}</div>
    @endif

    <form wire:submit="save" class="space-y-4">
        {{-- Data toko --}}
        <div class="space-y-3 rounded-2xl bg-white p-4 shadow">
            <h2 class="font-semibold">Data Toko</h2>

            <div>
                <label class="mb-1 block text-sm font-medium">Nama toko</label>
                <input type="text" wire:model="name" class="w-full rounded-xl border border-gray-300 px-3 py-2">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Nomor telepon</label>
                <input type="text" wire:model="phone" class="w-full rounded-xl border border-gray-300 px-3 py-2">
                @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Alamat</label>
                <textarea wire:model="address" rows="2" class="w-full rounded-xl border border-gray-300 px-3 py-2"></textarea>
                @error('address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Titik pick-up --}}
        <div class="space-y-3 rounded-2xl bg-white p-4 shadow">
            <h2 class="font-semibold">Titik Penjemputan (Pick-Up)</h2>
            <p class="text-sm text-gray-500">Klik peta atau geser penanda untuk menentukan titik pick-up di area Banyuwangi.</p>

            <div wire:ignore>
                <div id="pickup-map" class="h-72 w-full overflow-hidden rounded-xl bg-gray-100"></div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="mb-1 block text-sm font-medium">Latitude</label>
                    <input type="text" wire:model="latitude" class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    @error('latitude') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Longitude</label>
                    <input type="text" wire:model="longitude" class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    @error('longitude') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Catatan penjemputan</label>
                <textarea wire:model="pickupNotes" rows="2" placeholder="Contoh: ambil di kasir depan, sebelah ATM"
                          class="w-full rounded-xl border border-gray-300 px-3 py-2"></textarea>
                @error('pickupNotes') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Rekening --}}
        <div class="space-y-3 rounded-2xl bg-white p-4 shadow">
            <h2 class="font-semibold">Rekening Penampung</h2>

            <div>
                <label class="mb-1 block text-sm font-medium">Nama bank</label>
                <input type="text" wire:model="bankName" placeholder="BCA / BRI / Mandiri ..." class="w-full rounded-xl border border-gray-300 px-3 py-2">
                @error('bankName') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Nomor rekening</label>
                <input type="text" inputmode="numeric" wire:model="bankAccountNumber" class="w-full rounded-xl border border-gray-300 px-3 py-2">
                @error('bankAccountNumber') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Nama pemilik rekening</label>
                <input type="text" wire:model="bankAccountName" class="w-full rounded-xl border border-gray-300 px-3 py-2">
                @error('bankAccountName') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <button type="submit" wire:loading.attr="disabled" wire:target="save"
                class="w-full rounded-xl bg-amber-600 px-4 py-3 font-semibold text-white hover:bg-amber-700 disabled:opacity-50">
            <span wire:loading.remove wire:target="save">Simpan Profil</span>
            <span wire:loading wire:target="save">Menyimpan...</span>
        </button>
    </form>

    @script
    <script>
        {
            const key = @js(config('outlet.google_maps_key'));
            const el = document.getElementById('pickup-map');

            if (!key) {
                el.innerHTML = '<p class="p-4 text-sm text-gray-500">Peta nonaktif: GOOGLE_MAPS_API_KEY belum diisi di .env. Isi latitude dan longitude secara manual.</p>';
            } else {
                const loadMaps = () => {
                    if (window.google && window.google.maps) return Promise.resolve();
                    if (!window.__gmapsLoading) {
                        window.__gmapsLoading = new Promise((resolve, reject) => {
                            window.__gmapsReady = resolve;
                            const s = document.createElement('script');
                            s.src = 'https://maps.googleapis.com/maps/api/js?key=' + encodeURIComponent(key) + '&callback=__gmapsReady';
                            s.async = true;
                            s.onerror = reject;
                            document.head.appendChild(s);
                        });
                    }
                    return window.__gmapsLoading;
                };

                loadMaps().then(() => {
                    const start = {
                        lat: parseFloat($wire.latitude) || -8.2192,
                        lng: parseFloat($wire.longitude) || 114.3691,
                    };

                    const map = new google.maps.Map(el, {
                        center: start,
                        zoom: 14,
                        streetViewControl: false,
                        mapTypeControl: false,
                    });

                    const marker = new google.maps.Marker({ position: start, map, draggable: true });

                    const pick = (latLng) => {
                        marker.setPosition(latLng);
                        $wire.$set('latitude', latLng.lat().toFixed(7), false);
                        $wire.$set('longitude', latLng.lng().toFixed(7), false);
                    };

                    map.addListener('click', (e) => pick(e.latLng));
                    marker.addListener('dragend', (e) => pick(e.latLng));
                }).catch(() => {
                    el.innerHTML = '<p class="p-4 text-sm text-red-600">Peta gagal dimuat. Periksa API key dan koneksi.</p>';
                });
            }
        }
    </script>
    @endscript
</div>