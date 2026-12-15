<div class="mx-auto max-w-4xl space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Katalog Produk</h1>
            <p class="text-sm text-gray-500">Geser sakelar untuk menandai roti tersedia atau habis hari ini.</p>
        </div>
        <button type="button" wire:click="create"
                class="rounded-xl bg-amber-600 px-4 py-2 font-semibold text-white hover:bg-amber-700">
            + Tambah Produk
        </button>
    </div>

    @if ($notice)
        <div class="rounded-xl p-3 text-sm {{ $noticeType === 'error' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
            {{ $notice }}
        </div>
    @endif

    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari produk..."
           class="w-full rounded-xl border border-gray-300 px-3 py-2 focus:border-amber-500 focus:ring-amber-500">

    <div class="overflow-hidden rounded-2xl bg-white shadow">
        @forelse ($products as $product)
            <div wire:key="product-{{ $product->id }}" class="flex items-center gap-3 border-b border-gray-100 p-3 last:border-0">
                @if ($product->image_path)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($product->image_path) }}" alt="{{ $product->name }}"
                         class="h-14 w-14 rounded-xl object-cover">
                @else
                    <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-amber-100 text-2xl">🥐</div>
                @endif

                <div class="min-w-0 flex-1">
                    <p class="truncate font-semibold text-gray-900">{{ $product->name }}</p>
                    <p class="text-sm text-gray-500">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <p class="text-xs font-medium {{ $product->is_available ? 'text-green-600' : 'text-red-600' }}">
                        {{ $product->is_available ? 'Tersedia' : 'Habis' }}
                    </p>
                </div>

                <button type="button" wire:click="toggle({{ $product->id }})"
                        role="switch" aria-checked="{{ $product->is_available ? 'true' : 'false' }}"
                        aria-label="Sakelar stok {{ $product->name }}"
                        class="relative h-7 w-12 shrink-0 rounded-full transition {{ $product->is_available ? 'bg-green-500' : 'bg-gray-300' }}">
                    <span class="absolute left-0.5 top-0.5 h-6 w-6 rounded-full bg-white shadow transition {{ $product->is_available ? 'translate-x-5' : '' }}"></span>
                </button>

                <div class="flex shrink-0 gap-2 text-sm">
                    <button type="button" wire:click="edit({{ $product->id }})" class="font-medium text-amber-700 hover:underline">Ubah</button>
                    <button type="button" wire:click="delete({{ $product->id }})"
                            wire:confirm="Hapus produk {{ $product->name }}?"
                            class="font-medium text-red-600 hover:underline">Hapus</button>
                </div>
            </div>
        @empty
            <p class="p-6 text-center text-sm text-gray-500">Belum ada produk. Klik "Tambah Produk" untuk memulai.</p>
        @endforelse
    </div>

    {{ $products->links() }}

    {{-- Modal form --}}
    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-black/50 p-0 sm:items-center sm:p-4">
            <form wire:submit="save" class="max-h-[90vh] w-full max-w-lg space-y-3 overflow-y-auto rounded-t-2xl bg-white p-5 shadow-xl sm:rounded-2xl">
                <h2 class="text-lg font-bold">{{ $editingId ? 'Ubah Produk' : 'Tambah Produk' }}</h2>

                <div>
                    <label class="mb-1 block text-sm font-medium">Nama</label>
                    <input type="text" wire:model="name" class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Harga (Rp)</label>
                    <input type="number" wire:model="price" min="1000" step="500" class="w-full rounded-xl border border-gray-300 px-3 py-2">
                    @error('price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Deskripsi</label>
                    <textarea wire:model="description" rows="3" class="w-full rounded-xl border border-gray-300 px-3 py-2"></textarea>
                    @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Foto (maks 2 MB)</label>
                    <input type="file" wire:model="photo" accept="image/*" class="w-full text-sm">
                    <div wire:loading wire:target="photo" class="mt-1 text-xs text-blue-600">Mengunggah...</div>
                    @error('photo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

                    @if ($photo)
                        <img src="{{ $photo->temporaryUrl() }}" class="mt-2 h-24 w-24 rounded-xl object-cover" alt="Pratinjau">
                    @elseif ($currentImage)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($currentImage) }}" class="mt-2 h-24 w-24 rounded-xl object-cover" alt="Foto saat ini">
                    @endif
                </div>

                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" wire:model="isAvailable" class="rounded border-gray-300 text-amber-600">
                    Tersedia hari ini
                </label>

                <div class="flex gap-2 pt-2">
                    <button type="button" wire:click="closeForm" class="flex-1 rounded-xl border border-gray-300 px-4 py-2 font-semibold">Batal</button>
                    <button type="submit" wire:loading.attr="disabled" wire:target="save,photo"
                            class="flex-1 rounded-xl bg-amber-600 px-4 py-2 font-semibold text-white hover:bg-amber-700 disabled:opacity-50">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>