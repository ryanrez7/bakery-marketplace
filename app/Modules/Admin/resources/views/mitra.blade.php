
@extends('admin::layouts.admin')

@section('title', 'Data Mitra')

@section('content')
<style>
    .mitra-page { color: #473522; }
    .mitra-heading {
        display:flex; justify-content:space-between; align-items:center;
        gap:20px; margin-bottom:26px;
    }
    .mitra-heading h1 { font-size:27px; font-weight:750; letter-spacing:-.7px; }
    .mitra-heading p { color:#958779; font-size:13px; margin-top:5px; }
    .mitra-btn {
        background:#473522; color:white; padding:12px 19px;
        border-radius:11px; font-size:13px; font-weight:600;
        transition:.2s; cursor:pointer;
    }
    .mitra-btn:hover { background:#735337; transform:translateY(-1px); }

    .mitra-stats {
        display:grid; grid-template-columns:repeat(3,minmax(0,1fr));
        gap:18px; margin-bottom:24px;
    }
    .mitra-stat {
        background:white; border:1px solid #eee5d9;
        border-radius:16px; padding:21px;
        box-shadow:0 3px 12px rgba(71,53,34,.035);
    }
    .mitra-stat-top { display:flex; justify-content:space-between; align-items:center; }
    .mitra-stat-label { font-size:13px; color:#887b6d; }
    .mitra-stat-icon {
        width:39px; height:39px; display:flex; align-items:center;
        justify-content:center; border-radius:12px;
        background:#f5ecdf; color:#765333; font-size:19px;
    }
    .mitra-stat-value { font-size:29px; font-weight:750; margin-top:13px; }
    .mitra-stat-note { color:#a39789; font-size:12px; margin-top:3px; }

    .mitra-panel {
        background:white; border:1px solid #eee5d9;
        border-radius:16px; box-shadow:0 3px 12px rgba(71,53,34,.035);
        margin-bottom:22px; overflow:hidden;
    }
    .mitra-filter {
        display:flex; align-items:center; gap:12px; padding:17px;
    }
    .mitra-input {
        width:100%; border:1px solid #e9dfd2; border-radius:10px;
        padding:11px 14px; background:#fffdfa; color:#473522;
        font-size:13px; outline:none;
    }
    .mitra-input:focus { border-color:#9b7650; box-shadow:0 0 0 3px #9b765020; }
    .mitra-search { flex:1; }
    .mitra-select { width:165px; }
    .mitra-filter-btn {
        padding:11px 19px; border-radius:10px; background:#8b6745;
        color:white; font-size:13px; font-weight:600;
    }
    .mitra-reset {
        padding:11px 17px; border:1px solid #e9dfd2;
        border-radius:10px; color:#765b40; font-size:13px;
    }

    .mitra-table-head {
        padding:20px 21px 15px; display:flex;
        justify-content:space-between; align-items:center;
    }
    .mitra-table-head h2 { font-weight:700; font-size:16px; }
    .mitra-table-head p { color:#a39789; font-size:12px; margin-top:4px; }
    .mitra-table { width:100%; border-collapse:collapse; white-space:nowrap; }
    .mitra-table thead { background:#f8f3eb; }
    .mitra-table th {
        padding:14px 18px; color:#80694f; font-size:11px;
        text-transform:uppercase; letter-spacing:.5px; font-weight:700;
        text-align:left;
    }
    .mitra-table td {
        padding:15px 18px; border-top:1px solid #f1ece5;
        font-size:12px; color:#74695e;
    }
    .mitra-table tbody tr:hover { background:#fdfaf5; }
    .mitra-name { color:#473522!important; font-weight:650; }
    .mitra-status {
        display:inline-flex; align-items:center; gap:6px;
        padding:6px 10px; border-radius:20px;
        font-size:11px; font-weight:650;
    }
    .mitra-active { background:#eaf5eb; color:#39764a; }
    .mitra-inactive { background:#fbecec; color:#b34e4e; }
    .mitra-action {
        padding:7px 11px; border-radius:8px; font-size:11px;
        font-weight:600; cursor:pointer;
    }
    .mitra-edit { background:#f3eadc; color:#765333; }
    .mitra-delete { background:#fceeee; color:#b34e4e; }
    .mitra-pagination { padding:17px 20px; border-top:1px solid #f1ece5; }

    .mitra-alert { padding:13px 16px; border-radius:11px; margin-bottom:17px; font-size:13px; }
    .mitra-success { background:#eaf5eb; color:#39764a; }
    .mitra-error { background:#fbecec; color:#b34e4e; }

    .mitra-modal {
        position:fixed; inset:0; z-index:100;
        background:rgba(35,25,16,.55); padding:20px;
        display:none; align-items:center; justify-content:center;
    }
    .mitra-modal.open { display:flex; }
    .mitra-modal-box {
        width:100%; max-width:490px; max-height:90vh;
        overflow-y:auto; background:#fffdfa; border-radius:18px;
        box-shadow:0 20px 60px #0003;
    }
    .mitra-modal-header {
        display:flex; justify-content:space-between; align-items:center;
        padding:21px 24px; border-bottom:1px solid #eee5d9;
    }
    .mitra-modal-header h2 { font-size:17px; font-weight:700; }
    .mitra-modal-body { padding:23px 24px; }
    .mitra-field { margin-bottom:15px; }
    .mitra-field label { display:block; font-size:12px; font-weight:650; margin-bottom:7px; }
    .mitra-field input, .mitra-field select {
        width:100%; padding:11px 13px; border:1px solid #e9dfd2;
        border-radius:9px; outline:none; background:white; font-size:13px;
    }
    .mitra-field input:focus, .mitra-field select:focus { border-color:#9b7650; }
    .mitra-modal-footer {
        display:flex; justify-content:flex-end; gap:10px;
        padding-top:8px;
    }
    .mitra-cancel {
        padding:11px 17px; border:1px solid #e9dfd2;
        border-radius:9px; font-size:13px;
    }

    @media(max-width:900px) {
        .mitra-stats { grid-template-columns:repeat(2,minmax(0,1fr)); }
    }
    @media(max-width:600px) {
        .mitra-heading { align-items:flex-start; flex-direction:column; }
        .mitra-stats { grid-template-columns:1fr; }
        .mitra-filter { flex-direction:column; align-items:stretch; }
        .mitra-select { width:100%; }
    }
</style>

<div class="mitra-page">

    <div class="mitra-heading">
        <div>
            <h1>Data Mitra</h1>
            <p>Kelola dan pantau seluruh toko yang bergabung di Bakery Marketplace.</p>
        </div>
        <button type="button" onclick="bukaTambah()" class="mitra-btn">
            + Tambah Mitra
        </button>
    </div>

    @if(session('success'))
        <div class="mitra-alert mitra-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="mitra-alert mitra-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="mitra-alert mitra-error">
            <strong>Periksa kembali data:</strong>
            <ul style="padding-left:18px;list-style:disc;margin-top:5px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mitra-stats">
        <div class="mitra-stat">
            <div class="mitra-stat-top">
                <span class="mitra-stat-label">Total Mitra</span>
                <span class="mitra-stat-icon">🏪</span>
            </div>
            <div class="mitra-stat-value">{{ $totalMitra }}</div>
            <div class="mitra-stat-note">Seluruh toko terdaftar</div>
        </div>

        <div class="mitra-stat">
            <div class="mitra-stat-top">
                <span class="mitra-stat-label">Mitra Aktif</span>
                <span class="mitra-stat-icon">✓</span>
            </div>
            <div class="mitra-stat-value" style="color:#438357">{{ $mitraAktif }}</div>
            <div class="mitra-stat-note">Toko berstatus aktif</div>
        </div>

        <div class="mitra-stat">
            <div class="mitra-stat-top">
                <span class="mitra-stat-label">Mitra Nonaktif</span>
                <span class="mitra-stat-icon">−</span>
            </div>
            <div class="mitra-stat-value" style="color:#bd6560">{{ $mitraNonaktif }}</div>
            <div class="mitra-stat-note">Toko tidak aktif</div>
        </div>
    </div>

    <div class="mitra-panel">
        <form method="GET" action="{{ route('admin.mitra') }}" class="mitra-filter">
            <div class="mitra-search">
                <input class="mitra-input" type="search" name="cari"
                    value="{{ request('cari') }}"
                    placeholder="⌕  Cari nama toko...">
            </div>

            <select class="mitra-input mitra-select" name="status">
                <option value="">Semua Status</option>
                <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Nonaktif" {{ request('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>

            <button class="mitra-filter-btn" type="submit">Terapkan</button>
            <a class="mitra-reset" href="{{ route('admin.mitra') }}">Reset</a>
        </form>
    </div>

    <div class="mitra-panel">
        <div class="mitra-table-head">
            <div>
                <h2>Daftar Mitra</h2>
                <p>Informasi toko yang tersimpan di database.</p>
            </div>
            <span style="font-size:12px;color:#998b7b">
                {{ $mitra->total() }} toko
            </span>
        </div>

        <div style="overflow-x:auto">
            <table class="mitra-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Toko</th>
                        <th>Kategori</th>
                        <th>Alamat</th>
                        <th>No. Telepon</th>
                        <th>Outlet</th>
                        <th>Status</th>
                        <th style="text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mitra as $index => $item)
                        <tr>
                            <td>{{ $mitra->firstItem() + $index }}</td>
                            <td class="mitra-name">{{ $item->nama_toko }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td>{{ $item->alamat }}</td>
                            <td>{{ $item->no_telepon }}</td>
                            <td>
                                @if($item->bakery_id)
                                    <div style="font-weight:600;color:#473522">
                                        {{ $item->bakery_name ?? 'Bakery terhubung' }}
                                    </div>
                                    <small style="color:{{ (int) $item->bakery_active === 1 ? '#438357' : '#b7791f' }}">
                                        {{ (int) $item->bakery_active === 1 ? 'Outlet aktif' : 'Outlet nonaktif' }}
                                    </small>
                                @else
                                    <span style="color:#998b7b">Belum terhubung</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status === 'Aktif')
                                    <span class="mitra-status mitra-active">● Aktif</span>
                                @else
                                    <span class="mitra-status mitra-inactive">● Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex;justify-content:center;gap:7px">
                                    <button type="button" class="mitra-action mitra-edit"
                                        onclick="bukaEdit({{ json_encode($item) }})">
                                        Edit
                                    </button>

                                    <form method="POST"
                                        action="{{ route('admin.mitra.destroy', $item->id) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus toko ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="mitra-action mitra-delete" type="submit">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;padding:45px;color:#998b7b">
                                Tidak ada data mitra yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mitra-pagination">
            {{ $mitra->links() }}
        </div>
    </div>
</div>

<div id="modalMitra" class="mitra-modal">
    <div class="mitra-modal-box">
        <div class="mitra-modal-header">
            <h2 id="judulModal">Tambah Mitra Baru</h2>
            <button type="button" onclick="tutupModal()" style="font-size:24px;color:#958779">×</button>
        </div>

        <form id="formMitra" method="POST" action="{{ route('admin.mitra.store') }}">
            @csrf
            <input type="hidden" id="methodForm" name="_method" value="POST">

            <div class="mitra-modal-body">
                <div class="mitra-field">
                    <label>Nama Toko</label>
                    <input type="text" name="nama_toko" id="nama_toko" required>
                </div>

                <div class="mitra-field">
                    <label>Kategori</label>
                    <input type="text" name="kategori" id="kategori" placeholder="Contoh: Bakery" required>
                </div>

                <div class="mitra-field">
                    <label>Alamat</label>
                    <input type="text" name="alamat" id="alamat" required>
                </div>

                <div class="mitra-field">
                    <label>Nomor Telepon</label>
                    <input type="text" name="no_telepon" id="no_telepon" required>
                </div>

                <div class="mitra-field">
                    <label>Hubungkan ke Outlet (Opsional)</label>
                    <select name="bakery_id" id="bakery_id">
                        <option value="">Tidak dihubungkan</option>
                    </select>
                    <small style="display:block;margin-top:5px;color:#998b7b">
                        Bakery yang sudah terhubung dengan toko lain tidak dapat dipilih.
                    </small>
                </div>
                <div class="mitra-field">
                    <label>Status Mitra</label>
                    <select name="status" id="status" required>
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>

                <div class="mitra-modal-footer">
                    <button type="button" class="mitra-cancel" onclick="tutupModal()">Batal</button>
                    <button type="submit" class="mitra-btn">Simpan Data</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const modalMitra = document.getElementById('modalMitra');
    const formMitra = document.getElementById('formMitra');
    const daftarBakeries = @json($bakeries);
    const selectBakery = document.getElementById('bakery_id');

    function isiPilihanBakery(currentTokoId = null, selectedBakeryId = null) {
        selectBakery.innerHTML = '';

        const kosong = document.createElement('option');
        kosong.value = '';
        kosong.textContent = 'Tidak dihubungkan';
        selectBakery.appendChild(kosong);

        daftarBakeries.forEach(bakery => {
            const sudahTerhubung = bakery.linked_toko_id !== null
                && bakery.linked_toko_id !== ''
                && Number(bakery.linked_toko_id) !== Number(currentTokoId);

            const terhubungDenganIni = bakery.linked_toko_id !== null
                && bakery.linked_toko_id !== ''
                && Number(bakery.linked_toko_id) === Number(currentTokoId);

            const option = document.createElement('option');
            option.value = bakery.id;
            option.disabled = sudahTerhubung;

            let keterangan = '';

            if (sudahTerhubung) {
                keterangan = ` — sudah terhubung dengan ${bakery.linked_toko_name}`;
            } else if (terhubungDenganIni) {
                keterangan = ' — terhubung dengan toko ini';
            } else {
                keterangan = Number(bakery.is_active) === 1
                    ? ' — aktif'
                    : ' — nonaktif';
            }

            option.textContent = bakery.name + keterangan;
            selectBakery.appendChild(option);
        });

        selectBakery.value = selectedBakeryId
            ? String(selectedBakeryId)
            : '';
    }

    function bukaTambah() {
        formMitra.reset();
        formMitra.action = @json(route('admin.mitra.store'));
        document.getElementById('methodForm').value = 'POST';
        document.getElementById('judulModal').textContent = 'Tambah Mitra Baru';
        isiPilihanBakery();
        modalMitra.classList.add('open');
    }

    function bukaEdit(item) {
        formMitra.action = `/admin/mitra/${item.id}`;
        document.getElementById('methodForm').value = 'PUT';
        document.getElementById('judulModal').textContent = 'Edit Data Mitra';

        document.getElementById('nama_toko').value = item.nama_toko;
        document.getElementById('kategori').value = item.kategori;
        document.getElementById('alamat').value = item.alamat;
        document.getElementById('no_telepon').value = item.no_telepon;
        document.getElementById('status').value = item.status;
        isiPilihanBakery(item.id, item.bakery_id);

        modalMitra.classList.add('open');
    }

    function tutupModal() {
        modalMitra.classList.remove('open');
    }

    modalMitra.addEventListener('click', function(event) {
        if (event.target === modalMitra) tutupModal();
    });
</script>
@endsection
