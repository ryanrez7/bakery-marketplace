<?php

namespace App\Modules\Outlet\Http\Livewire;

use App\Modules\Outlet\Models\Bakery;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('outlet::layouts.app')]
#[Title('Profil Toko')]
class OutletProfile extends Component
{
    public string $name = '';

    public string $phone = '';

    public string $address = '';

    public string $pickupNotes = '';

    public string $latitude = '';

    public string $longitude = '';

    public string $bankName = '';

    public string $bankAccountNumber = '';

    public string $bankAccountName = '';

    public string $notice = '';

    public function mount(): void
    {
        $bakery = Bakery::query()->findOrFail((int) auth()->user()->bakery_id);

        $this->name = $bakery->name;
        $this->phone = (string) $bakery->phone;
        $this->address = (string) $bakery->address;
        $this->pickupNotes = (string) $bakery->pickup_notes;
        $this->latitude = $bakery->latitude !== null ? (string) $bakery->latitude : '';
        $this->longitude = $bakery->longitude !== null ? (string) $bakery->longitude : '';
        $this->bankName = (string) $bakery->bank_name;
        $this->bankAccountNumber = (string) $bakery->bank_account_number;
        $this->bankAccountName = (string) $bakery->bank_account_name;
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'address' => ['required', 'string', 'max:500'],
            'pickupNotes' => ['nullable', 'string', 'max:500'],
            // Kotak kasar wilayah Kabupaten Banyuwangi.
            'latitude' => ['required', 'numeric', 'between:-8.85,-7.90'],
            'longitude' => ['required', 'numeric', 'between:113.80,114.70'],
            'bankName' => ['required', 'string', 'max:60'],
            'bankAccountNumber' => ['required', 'regex:/^[0-9]{6,30}$/'],
            'bankAccountName' => ['required', 'string', 'max:100'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'Nama toko wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Format nomor telepon tidak valid.',
            'address.required' => 'Alamat wajib diisi.',
            'latitude.required' => 'Pilih titik pick-up di peta.',
            'longitude.required' => 'Pilih titik pick-up di peta.',
            'latitude.between' => 'Titik harus berada di wilayah Banyuwangi.',
            'longitude.between' => 'Titik harus berada di wilayah Banyuwangi.',
            'bankName.required' => 'Nama bank wajib diisi.',
            'bankAccountNumber.required' => 'Nomor rekening wajib diisi.',
            'bankAccountNumber.regex' => 'Nomor rekening hanya boleh angka (6-30 digit).',
            'bankAccountName.required' => 'Nama pemilik rekening wajib diisi.',
        ];
    }

    public function save(): void
    {
        $this->validate();

        Bakery::query()->findOrFail((int) auth()->user()->bakery_id)->update([
            'name' => trim($this->name),
            'phone' => trim($this->phone),
            'address' => trim($this->address),
            'pickup_notes' => $this->pickupNotes !== '' ? trim($this->pickupNotes) : null,
            'latitude' => (float) $this->latitude,
            'longitude' => (float) $this->longitude,
            'bank_name' => trim($this->bankName),
            'bank_account_number' => trim($this->bankAccountNumber),
            'bank_account_name' => trim($this->bankAccountName),
        ]);

        $this->notice = 'Profil toko berhasil disimpan.';
    }

    public function render()
    {
        return view('outlet::livewire.outlet-profile');
    }
}