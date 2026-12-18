<?php

namespace App\Modules\Outlet\Database\Seeders;

use App\Models\User;
use App\Modules\Outlet\Enums\VoucherStatus;
use App\Modules\Outlet\Models\Bakery;
use App\Modules\Outlet\Models\Order;
use App\Modules\Outlet\Models\Product;
use App\Modules\Outlet\Models\Voucher;
use Carbon\CarbonInterface;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OutletDemoSeeder extends Seeder
{
    public function run(): void
    {
        $bakeryA = Bakery::updateOrCreate(['slug' => 'roti-pesisir'], [
            'name' => 'Roti Pesisir Banyuwangi', 'phone' => '081234567890',
            'address' => 'Jl. Gajah Mada, Banyuwangi',
            'latitude' => -8.2192, 'longitude' => 114.3691,
            'bank_name' => 'BCA', 'bank_account_number' => '1234567890', 'bank_account_name' => 'Roti Pesisir',
            'hold_balance' => 62000, 'available_balance' => 15000, 'is_active' => true,
        ]);

        $bakeryB = Bakery::updateOrCreate(['slug' => 'kue-blambangan'], [
            'name' => 'Kue Blambangan', 'phone' => '085234567890',
            'address' => 'Jl. Ahmad Yani, Banyuwangi',
            'latitude' => -8.2300, 'longitude' => 114.3600,
            'bank_name' => 'BRI', 'bank_account_number' => '9876543210', 'bank_account_name' => 'Kue Blambangan',
            'hold_balance' => 40000, 'available_balance' => 0, 'is_active' => true,
        ]);

        // Akun outlet milik tim (outlet@bakery.test) ditautkan ke toko A.
        $this->makeUser('outlet@bakery.test', 'Outlet Demo', 'outlet', $bakeryA->id);
        $this->makeUser('outlet-b@bakery.test', 'Outlet Toko B', 'outlet', $bakeryB->id);
        $customer = $this->makeUser('budi@bakery.test', 'Budi Pelanggan', 'user', null);

        $sobek = $this->product($bakeryA, 'Roti Sobek Cokelat', 15000);
        $croissant = $this->product($bakeryA, 'Croissant Butter', 20000);
        $donat = $this->product($bakeryA, 'Donat Kentang', 12000);
        $bolu = $this->product($bakeryB, 'Bolu Pandan', 40000);

        // Mitra A
        $this->voucher($customer, $bakeryA, $sobek, 2, 'BKR-A-ACTIVE1', VoucherStatus::Active, now()->addDays(7));
        $this->voucher($customer, $bakeryA, $croissant, 1, 'BKR-A-ACTIVE2', VoucherStatus::Active, now()->addDays(7));
        $this->voucher($customer, $bakeryA, $donat, 1, 'BKR-A-EXPIRED', VoucherStatus::Active, now()->subDay());
        $this->voucher($customer, $bakeryA, $sobek, 1, 'BKR-A-USED', VoucherStatus::Redeemed, now()->addDays(7), now()->subHour());

        // Mitra B
        $this->voucher($customer, $bakeryB, $bolu, 1, 'BKR-B-ACTIVE1', VoucherStatus::Active, now()->addDays(7));
    }

    private function makeUser(string $email, string $name, string $role, ?int $bakeryId): User
    {
        $user = User::query()->firstOrNew(['email' => $email]);

        if (! $user->exists) {
            $user->name = $name;
            $user->password = Hash::make('password');
        }

        $user->forceFill([
            'role' => $role,
            'status' => 'active',
            'bakery_id' => $bakeryId,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        return $user;
    }

    private function product(Bakery $bakery, string $name, int $price): Product
    {
        return Product::withoutGlobalScopes()->firstOrCreate(
            ['bakery_id' => $bakery->id, 'name' => $name],
            ['price' => $price, 'is_available' => true]
        );
    }

    private function voucher(
        User $customer,
        Bakery $bakery,
        Product $product,
        int $qty,
        string $token,
        VoucherStatus $status,
        ?CarbonInterface $expiresAt,
        ?CarbonInterface $redeemedAt = null
    ): void {
        if (Voucher::withoutGlobalScopes()->where('token', $token)->exists()) {
            return;
        }

        $amount = $product->price * $qty;

        $order = Order::create([
            'bakery_id' => $bakery->id,
            'user_id' => $customer->id,
            'code' => 'ORD-'.Str::upper(Str::random(8)),
            'total_amount' => $amount,
            'status' => 'paid',
        ]);

        Voucher::create([
            'bakery_id' => $bakery->id,
            'order_id' => $order->id,
            'product_id' => $product->id,
            'token' => $token,
            'quantity' => $qty,
            'amount' => $amount,
            'status' => $status,
            'expires_at' => $expiresAt,
            'redeemed_at' => $redeemedAt,
        ]);
    }
}