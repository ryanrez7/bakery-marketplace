
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan - Bakery Marketplace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/sidebar-user.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pesanan-user.css') }}">
</head>
<body>

@include('user::components.sidebar')

<main class="main">
    <section class="order-box">
        <header class="order-header">
            <h1>Pesanan</h1>
        </header>

        <div class="order-body">
            <nav class="order-tabs">
                <a href="{{ url()->current() }}"
                   class="tab {{ !$status ? 'active' : '' }}">
                    Semua
                </a>

                <a href="{{ url()->current() }}?status=active"
                   class="tab {{ $status === 'active' ? 'active' : '' }}">
                    Belum Ditukar
                </a>

                <a href="{{ url()->current() }}?status=pending"
                   class="tab {{ $status === 'pending' ? 'active' : '' }}">
                    Menunggu Pembayaran
                </a>

                <a href="{{ url()->current() }}?status=redeemed"
                   class="tab {{ $status === 'redeemed' ? 'active' : '' }}">
                    Selesai
                </a>
            </nav>

            @forelse($orders as $item)
                <article
                    class="order-item
                    {{ $status === 'active' && $item->kode_qr && $item->status_voucher === 'active' ? 'clickable-order' : '' }}"

                    @if($status === 'active' && $item->kode_qr && $item->status_voucher === 'active')
                        role="button"
                        tabindex="0"
                        data-qr="{{ $item->kode_qr }}"
                        onclick="showVoucher(this)"
                        onkeydown="if(event.key === 'Enter' || event.key === ' '){event.preventDefault();showVoucher(this);}"
                    @endif
                >
                    <img
                        src="{{ asset('images/menus/' . $item->gambar) }}"
                        alt="{{ $item->nama_produk }}"
                        class="order-img"
                    >

                    <div class="order-info">
                        <h2>{{ $item->nama_produk }} - {{ $item->nama_toko }}</h2>

                        <p class="order-price">
                            Rp. {{ number_format($item->harga_satuan, 0, ',', '.') }}
                        </p>

                        <p>x {{ $item->jumlah }}</p>
                        <p>{{ $item->alamat }}</p>

                        @if($status === 'active' && $item->kode_qr && $item->status_voucher === 'active')
                            <span class="voucher-hint">Klik untuk melihat QR Voucher</span>
                        @elseif($status === 'active')
                            <span class="voucher-hint">QR Voucher belum tersedia</span>
                        @endif
                    </div>
                </article>
            @empty
                <p class="order-empty">Belum ada pesanan.</p>
            @endforelse
        </div>
    </section>
</main>

<!-- Modal QR Voucher -->
<div id="voucherModal" class="voucher-modal">
    <div class="voucher-content">
        <button type="button" class="voucher-close" onclick="closeVoucher()">
            &times;
        </button>

        <h2>QR Voucher</h2>
        <p>Tunjukkan QR ini kepada outlet saat mengambil pesanan.</p>

        <div id="qrcode"></div>

        <p class="voucher-note">Satu QR berlaku untuk satu pesanan.</p>
    </div>
</div>

<!-- Library pembuat QR Code -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
    function showVoucher(element) {
        const kodeQR = element.dataset.qr;

        if (!kodeQR) {
            alert('Kode voucher tidak ditemukan.');
            return;
        }

        if (typeof QRCode === 'undefined') {
            alert('Library QR Code gagal dimuat. Periksa koneksi internet.');
            return;
        }

        const modal = document.getElementById('voucherModal');
        const qrContainer = document.getElementById('qrcode');

        qrContainer.innerHTML = '';

        new QRCode(qrContainer, {
            text: kodeQR,
            width: 220,
            height: 220,
            correctLevel: QRCode.CorrectLevel.H
        });

        modal.classList.add('show');
    }

    function closeVoucher() {
        document.getElementById('voucherModal').classList.remove('show');
    }

    document.getElementById('voucherModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeVoucher();
        }
    });
</script>

</body>
</html>
