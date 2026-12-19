<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pembayaran - Bakery Marketplace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/sidebar-user.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard-user.css') }}">
    <link rel="stylesheet" href="{{ asset('css/searchbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/payment.css') }}">
</head>
<body>

    @include('user::components.sidebar')

    <main class="main">
        <!-- @include('user::components.searchbar', ['actionRoute' => route('menus.index')]) -->

        <section class="payment-page">

            <a href="{{ route('cart.index') }}" class="back-link">
                ← Kembali ke Keranjang
            </a>

            <h1 class="payment-title">Pembayaran</h1>
            <p class="payment-subtitle">
                Selesaikan pembayaran sebelum batas waktu berakhir.
            </p>

            @if (session('success'))
                <p>{{ session('success') }}</p>
            @endif

            @if (session('error'))
                <p>{{ session('error') }}</p>
            @endif

            <div class="payment-card">

                <div class="payment-header">
                    <span class="payment-label">Kode Transaksi</span>
                    <strong>{{ $pesanan->kode_transaksi }}</strong>
                </div>

                <div class="payment-total">
                    <span>Total Pembayaran</span>
                    <strong>
                        Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="payment-deadline">
                    <span>Status Pembayaran</span>
                    <strong>
                        {{ strtoupper($pesanan->status_pembayaran) }}
                    </strong>
                </div>

                <h2>Ringkasan Pesanan</h2>

                @foreach ($items as $item)
                    <div class="payment-product">
                        <div>
                            <strong>{{ $item->nama_produk }}</strong>
                            <p>
                                {{ $item->jumlah }} ×
                                Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                            </p>
                        </div>

                        <strong>
                            Rp {{ number_format($item->jumlah * $item->harga_satuan, 0, ',', '.') }}
                        </strong>
                    </div>
                @endforeach

                <div class="payment-schedule">
                    <span>Jadwal Pengambilan</span>
                    <strong>
                        {{ \Carbon\Carbon::parse($pesanan->tgl_ambil)->format('d-m-Y') }}
                        |
                        {{ $pesanan->jam_ambil }}
                    </strong>
                </div>

            </div>

            <div class="payment-card">

                @if (!$payment || $payment->status === 'expired' || $payment->status === 'cancelled')

                    <h2>Siap Melakukan Pembayaran?</h2>

                    <p>
                        Klik tombol di bawah untuk membuat transaksi
                        melalui Midtrans Sandbox.
                    </p>

                    <form action="{{ route('payment.create', $pesanan->id) }}" method="POST">
                        @csrf

                        <button type="submit" class="btn-pay">
                            Buat Pembayaran
                        </button>
                    </form>

                @elseif ($payment->status === 'pending' && $payment->snap_token)

                    <h2>Instruksi Pembayaran</h2>

                    <p>
                        Pembayaran diproses melalui Midtrans.
                        Pilih metode pembayaran pada halaman berikutnya.
                    </p>

                    <p>
                        Batas waktu pembayaran:
                        <strong id="payment-countdown"
                            data-expiry="{{ \Carbon\Carbon::parse($payment->waktu_kedaluwarsa)->timestamp }}">
                            Menghitung waktu...
                        </strong>
                    </p>

                    <button type="button" class="btn-pay" id="pay-button">
                        Bayar Sekarang
                    </button>

                @elseif ($payment->status === 'pending')

                    <h2>Transaksi Sedang Dipersiapkan</h2>

                    <p>
                        Token pembayaran belum tersedia.
                        Silakan coba membuat pembayaran kembali.
                    </p>

                    <form action="{{ route('payment.create', $pesanan->id) }}" method="POST">
                        @csrf

                        <button type="submit" class="btn-pay">
                            Coba Lagi
                        </button>
                    </form>

                @elseif ($payment->status === 'paid')

                    <h2>Pembayaran Berhasil!</h2>
                    <p>Pesanan kamu sudah dibayar.</p>

                @elseif ($payment->status === 'expired')

                    <h2>Waktu Pembayaran Habis</h2>
                    <p>Silakan buat pembayaran baru jika pesanan masih bisa dibayar.</p>

                @elseif ($payment->status === 'cancelled')

                    <h2>Pembayaran Dibatalkan</h2>
                    <p>Silakan buat transaksi pembayaran baru.</p>

                @endif

            </div>

        </section>
    </main>

    @if ($payment && $payment->status === 'pending' && $payment->snap_token)

        <script
            src="{{ config('midtrans.is_production')
                ? 'https://app.midtrans.com/snap/snap.js'
                : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('midtrans.client_key') }}">
        </script>

        <script>
            
        const payButton = document.getElementById('pay-button');

        payButton.addEventListener('click', function () {
            snap.pay(@json($payment->snap_token), {
                onSuccess: async function (result) {
                    try {
                        const response = await fetch(
                            @json(route('payment.check-status', $pesanan->id)),
                            {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': @json(csrf_token())
                                }
                            }
                        );

                        const data = await response.json();

                        if (!response.ok || !data.success) {
                            alert(data.message || 'Pembayaran belum berhasil dikonfirmasi.');
                            return;
                        }

                        if (data.status === 'paid') {
                            alert('Pembayaran berhasil dikonfirmasi!');

                            window.location.href = @json(route('orders.index'));
                        } else {
                            alert('Status pembayaran: ' + data.status);
                            window.location.reload();
                        }

                    } catch (error) {
                        console.error(error);
                        alert('Gagal menghubungi server untuk memeriksa pembayaran.');
                    }
                },

                onPending: function (result) {
                    alert('Pembayaran masih menunggu konfirmasi.');
                    window.location.reload();
                },

                onError: function (result) {
                    alert('Terjadi kesalahan saat memproses pembayaran.');
                },

                onClose: function () {
                    console.log('Halaman pembayaran ditutup.');
                }
            });
        });

        </script>

        <script>
            const countdown = document.getElementById('payment-countdown');

            if (countdown) {
                const expiry = Number(countdown.dataset.expiry) * 1000;
                let timer;

                function updateCountdown() {
                    const remaining = Math.max(
                        0,
                        Math.floor((expiry - Date.now()) / 1000)
                    );

                    const minutes = Math.floor(remaining / 60);
                    const seconds = remaining % 60;

                    countdown.textContent =
                        String(minutes).padStart(2, '0') + ':' +
                        String(seconds).padStart(2, '0');

                    if (remaining <= 0) {
                        countdown.textContent = 'Waktu habis';
                        clearInterval(timer);
                    }
                }

                updateCountdown();
                timer = setInterval(updateCountdown, 1000);
            }
        </script>

    @endif

</body>
</html>