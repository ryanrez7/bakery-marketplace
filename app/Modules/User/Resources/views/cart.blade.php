<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - Bakery Marketplace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/sidebar-user.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard-user.css') }}">
    <link rel="stylesheet" href="{{ asset('css/searchbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
</head>

<body>
    @include('user::components.sidebar')

    <main class="main">
        <!-- @include('user::components.searchbar', ['actionRoute' => route('menus.index')]) -->
         
        {{-- halaman keranjang --}}
        <section class="cart-card"> 
            <h1 class="cart-title">Keranjang</h1>
            {{--notifikasi--}}
            @if(session('success'))
                <div class="cart-alert">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="cart-alert">{{ session('error') }}</div>
            @endif

            @if(count($cart) > 0) {{--memeriksa keranjang memiliki produk. kalo > 0, menampilkan daftar produk--}}

                {{--form checkout--}}
                <form action="{{ route('checkout.index') }}" method="POST" id="checkout-form">
                    @csrf
                </form>

                <div class="cart-select-all">
                    <label>
                        {{--memilih produk--}}
                        <input type="checkbox" id="select-all">
                        Pilih Semua Produk dari Toko yang Sama
                    </label>
                </div>

                <div id="selection-message" class="cart-alert" style="display: none;"></div>

                {{--mengulang $cart menanmpilkan nama produk, harga, jumlah, subtotal--}}
                @foreach($cart as $id => $item)
                    <div class="cart-item">
                        
                        {{-- memilih produk yang ingin di check out--}}
                        <input
                            type="checkbox"
                            name="produk_dipilih[]"
                            value="{{ $id }}"
                            class="product-checkbox"
                            data-price="{{ $item['harga'] * $item['jumlah'] }}"
                            data-store-id="{{ $item['toko_id'] }}"
                            form="checkout-form"
                        >

                        <img
                            src="{{ asset('images/menus/menu-' . $item['id'] . '.jpg') }}"
                            alt="{{ $item['nama_produk'] }}"
                            class="item-img"
                        >

                        <div class="cart-info">
                            <div class="cart-name">
                                {{ $item['nama_produk'] }}
                            </div>

                            @if(!empty($item['nama_toko']))
                                <div class="cart-shop">
                                    {{ $item['nama_toko'] }}
                                </div>
                            @endif

                            <div class="cart-price">
                                Rp. {{ number_format($item['harga'], 0, ',', '.') }}
                                &middot;
                                Subtotal:
                                Rp. {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="cart-actions">

                            {{-- form up jumlah --}}
                            <form
                                action="{{ route('cart.update', $id) }}"
                                method="POST"
                                class="qty-form"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit" name="action" value="decrease" class="qty-btn">
                                    &lsaquo;
                                </button>

                                <span class="qty-val">{{ $item['jumlah'] }}</span>

                                <button type="submit" name="action" value="increase" class="qty-btn">
                                    &rsaquo;
                                </button>
                            </form>

                            {{-- form hapus --}}
                            <form action="{{ route('cart.destroy', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-remove">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </div>
                @endforeach

                <div class="cart-summary">
                    <div>
                        <div class="cart-total-label">
                            Total Produk Dipilih
                        </div>

                        <div class="cart-total-value" id="selected-total">
                            Rp. 0
                        </div>
                    </div>

                    <button
                        type="submit"
                        form="checkout-form"
                        class="btn-checkout"
                        id="checkout-button"
                        disabled
                    >
                    Lanjut Checkout
                    </button>
                </div>

            {{-- kalo keranjang kosong klo kosong memilih produk --}}
            @else
                <div class="cart-empty">
                    Keranjangmu masih kosong.
                    Yuk pilih menu dulu di
                    <a href="{{ route('menus.index') }}">Katalog Bakery</a>.
                </div>
            @endif
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const checkboxes = document.querySelectorAll('.product-checkbox');
            const selectAll = document.getElementById('select-all');
            const totalElement = document.getElementById('selected-total');
            const checkoutButton = document.getElementById('checkout-button');
            const messageElement = document.getElementById('selection-message');
            const checkoutForm = document.getElementById('checkout-form');

            if (!checkboxes.length) return;

            function getSelectedStore() {
                const selected = [...checkboxes].filter(cb => cb.checked);

                if (selected.length === 0) return null;

                return selected[0].dataset.storeId;
            }

            function updateTotal() {
                let total = 0;
                let selected = 0;

                checkboxes.forEach(function (checkbox) {
                    if (checkbox.checked) {
                        total += Number(checkbox.dataset.price);
                        selected++;
                    }
                });

                totalElement.textContent = 'Rp. ' + total.toLocaleString('id-ID');

                checkoutButton.disabled = selected === 0;

                const selectedStore = getSelectedStore();

                const sameStoreCount = [...checkboxes].filter(
                    cb => cb.dataset.storeId === selectedStore
                ).length;

                selectAll.checked = selected > 0 && selected === sameStoreCount;

                selectAll.indeterminate =
                    selected > 0 && selected < sameStoreCount;
            }

            checkboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {
                    const selectedStore = getSelectedStore();

                    const differentStoreSelected = [...checkboxes].some(
                        cb => cb.checked && cb.dataset.storeId !== selectedStore
                    );

                    if (differentStoreSelected) {
                        checkbox.checked = false;

                        messageElement.textContent =
                            'Produk yang dipilih harus berasal dari toko yang sama.';

                        messageElement.style.display = 'block';
                    } else {
                        messageElement.style.display = 'none';
                    }

                    updateTotal();
                });
            });

            selectAll.addEventListener('change', function () {
                const firstStore = checkboxes[0].dataset.storeId;

                checkboxes.forEach(function (checkbox) {
                    checkbox.checked =
                        selectAll.checked &&
                        checkbox.dataset.storeId === firstStore;
                });

                messageElement.style.display = 'none';

                updateTotal();
            });

            checkoutForm.addEventListener('submit', function (event) {
                const selected = [...checkboxes].filter(cb => cb.checked);

                if (selected.length === 0) {
                    event.preventDefault();
                    alert('Pilih minimal satu produk untuk checkout.');
                    return;
                }

                const stores = new Set(
                    selected.map(cb => cb.dataset.storeId)
                );

                if (stores.size > 1) {
                    event.preventDefault();
                    alert('Produk yang dipilih harus berasal dari satu toko.');
                }
            });

            updateTotal();
        });
    </script>
</body>

</html>
