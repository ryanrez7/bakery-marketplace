<?php

namespace App\Modules\Outlet\Http\Livewire;

use App\Models\Menu;
use App\Models\Toko;
use App\Modules\Outlet\Models\Product;
use App\Modules\Outlet\Models\Voucher;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('outlet::layouts.app')]
#[Title('Katalog Produk')]
class ProductManager extends Component
{
    use WithFileUploads, WithPagination;

    public string $search = '';
    public bool $showForm = false;
    public ?int $editingId = null;
    public string $name = '';
    public string $description = '';
    public string $price = '';
    public bool $isAvailable = true;
    public $photo = null;
    public ?string $currentImage = null;
    public string $notice = '';
    public string $noticeType = 'success';

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'Nama produk wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.integer' => 'Harga harus berupa angka bulat (tanpa titik/koma).',
            'price.min' => 'Harga minimal Rp 1.000.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    private function query()
    {
        return Product::query()
            ->where('bakery_id', (int) auth()->user()->bakery_id);
    }

    private function getLinkedStore(): ?Toko
    {
        return Toko::where(
            'bakery_id',
            (int) auth()->user()->bakery_id
        )->first();
    }

    private function syncMenu(Product $product, Toko $toko): void
    {
        $menuData = [
            'toko_id' => $toko->id,
            'nama_menu' => $product->name,
            'deskripsi' => $product->description,
            'harga' => $product->price,
            'foto' => $product->image_path,
            'status' => $product->is_available
                ? 'Tersedia'
                : 'Tidak Tersedia',
        ];

        $menu = $product->menu_id
            ? Menu::where('toko_id', $toko->id)
                ->find($product->menu_id)
            : null;

        if ($menu) {
            $menu->update($menuData);
        } else {
            $menu = Menu::create($menuData);

            $product->update([
                'menu_id' => $menu->id,
            ]);
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $product = $this->query()->findOrFail($id);

        $this->resetForm();

        $this->editingId = $product->id;
        $this->name = $product->name;
        $this->description = (string) $product->description;
        $this->price = (string) $product->price;
        $this->isAvailable = $product->is_available;
        $this->currentImage = $product->image_path;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        $toko = $this->getLinkedStore();

        if (! $toko) {
            $this->flash(
                'Akun Outlet belum terhubung dengan toko Admin.',
                'error'
            );
            return;
        }

        $bakeryId = (int) auth()->user()->bakery_id;

        $data = [
            'name' => trim($this->name),
            'description' => $this->description !== ''
                ? trim($this->description)
                : null,
            'price' => (int) $this->price,
            'is_available' => $this->isAvailable,
        ];

        $newImage = null;

        if ($this->photo) {
            $newImage = $this->photo->store('products', 'public');
            $data['image_path'] = $newImage;
        }

        try {
            DB::transaction(function () use (
                $data,
                $toko,
                $bakeryId
            ) {
                if ($this->editingId) {
                    $product = $this->query()
                        ->lockForUpdate()
                        ->findOrFail($this->editingId);

                    $product->update($data);
                } else {
                    $product = Product::create(
                        $data + ['bakery_id' => $bakeryId]
                    );
                }

                $this->syncMenu($product, $toko);
            });
        } catch (\Throwable $e) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        $this->flash(
            $this->editingId
                ? 'Produk berhasil diperbarui dan disinkronkan.'
                : 'Produk berhasil ditambahkan dan disinkronkan.'
        );

        $this->closeForm();
    }

    public function toggle(int $id): void
    {
        $product = $this->query()->findOrFail($id);
        $toko = $this->getLinkedStore();

        if (! $toko) {
            $this->flash('Toko belum terhubung dengan Outlet.', 'error');
            return;
        }

        DB::transaction(function () use ($product, $toko) {
            $product->update([
                'is_available' => ! $product->is_available,
            ]);

            $this->syncMenu($product, $toko);
        });

        $this->flash('Status produk berhasil diperbarui.');
    }

    public function delete(int $id): void
    {
        $product = $this->query()->findOrFail($id);

        $hasVouchers = Voucher::withoutGlobalScopes()
            ->where('product_id', $product->id)
            ->exists();

        if ($hasVouchers) {
            $this->flash(
                'Produk sudah pernah dibeli, tidak bisa dihapus. Matikan ketersediaannya saja.',
                'error'
            );
            return;
        }

        if ($product->menu_id) {
            $hasTransactions = DB::table('detail_transaksi')
                ->where('menu_id', $product->menu_id)
                ->exists();

            if ($hasTransactions) {
                $this->flash(
                    'Produk sudah memiliki riwayat transaksi dan tidak bisa dihapus.',
                    'error'
                );
                return;
            }
        }

        $image = $product->image_path;

        DB::transaction(function () use ($product) {
            if ($product->menu_id) {
                Menu::where('id', $product->menu_id)->delete();
            }

            $product->delete();
        });

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        $this->flash('Produk berhasil dihapus.');
    }

    public function closeForm(): void
    {
        $this->resetForm();
        $this->showForm = false;
    }

    private function resetForm(): void
    {
        $this->reset([
            'editingId',
            'name',
            'description',
            'price',
            'photo',
            'currentImage',
        ]);

        $this->isAvailable = true;
        $this->resetValidation();
    }

    private function flash(
        string $message,
        string $type = 'success'
    ): void {
        $this->notice = $message;
        $this->noticeType = $type;
    }

    public function render()
    {
        $products = $this->query()
            ->when(
                $this->search !== '',
                fn ($q) => $q->where(
                    'name',
                    'like',
                    '%' . $this->search . '%'
                )
            )
            ->latest()
            ->paginate(10);

        return view(
            'outlet::livewire.product-manager',
            ['products' => $products]
        );
    }
}
