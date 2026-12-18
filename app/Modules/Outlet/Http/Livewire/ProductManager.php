<?php

namespace App\Modules\Outlet\Http\Livewire;

use App\Modules\Outlet\Models\Product;
use App\Modules\Outlet\Models\Voucher;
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

    /** Query selalu dibatasi bakery_id milik staf (lapis kedua selain global scope). */
    private function query()
    {
        return Product::query()->where('bakery_id', (int) auth()->user()->bakery_id);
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

        $data = [
            'name' => trim($this->name),
            'description' => $this->description !== '' ? trim($this->description) : null,
            'price' => (int) $this->price,
            'is_available' => $this->isAvailable,
        ];

        if ($this->editingId) {
            $product = $this->query()->findOrFail($this->editingId);

            if ($this->photo) {
                if ($product->image_path) {
                    Storage::disk('public')->delete($product->image_path);
                }
                $data['image_path'] = $this->photo->store('products', 'public');
            }

            $product->update($data);
            $this->flash('Produk berhasil diperbarui.');
        } else {
            if ($this->photo) {
                $data['image_path'] = $this->photo->store('products', 'public');
            }

            Product::create($data + ['bakery_id' => (int) auth()->user()->bakery_id]);
            $this->flash('Produk berhasil ditambahkan.');
        }

        $this->closeForm();
    }

    public function toggle(int $id): void
    {
        $product = $this->query()->findOrFail($id);
        $product->update(['is_available' => ! $product->is_available]);
    }

    public function delete(int $id): void
    {
        $product = $this->query()->findOrFail($id);

        // Voucher memakai cascade delete; produk yang sudah punya voucher TIDAK boleh dihapus.
        $hasVouchers = Voucher::withoutGlobalScopes()->where('product_id', $product->id)->exists();

        if ($hasVouchers) {
            $this->flash('Produk sudah pernah dibeli, tidak bisa dihapus. Matikan sakelar stok sebagai gantinya.', 'error');

            return;
        }

        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();
        $this->flash('Produk dihapus.');
    }

    public function closeForm(): void
    {
        $this->resetForm();
        $this->showForm = false;
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'description', 'price', 'photo', 'currentImage']);
        $this->isAvailable = true;
        $this->resetValidation();
    }

    private function flash(string $message, string $type = 'success'): void
    {
        $this->notice = $message;
        $this->noticeType = $type;
    }

    public function render()
    {
        $products = $this->query()
            ->when($this->search !== '', fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'))
            ->latest()
            ->paginate(10);

        return view('outlet::livewire.product-manager', ['products' => $products]);
    }
}