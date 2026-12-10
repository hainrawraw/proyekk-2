@extends('pelanggan.layouts.app')

@section('title', ($isCustom ? 'Custom Buket' : 'Pesan Online') . ' | Rich Gallery')

@section('content')
@php
    $minimalQris = 500000;
    $waAdminNumber = '6287870221507';
    $hargaKatalog = (!$isCustom && $produk) ? (float) $produk->harga : 0;
    $budgetCustomAwal = (float) preg_replace('/[^\d]/', '', (string) old('budget_custom', 0));
    $hargaSatuanAwal = $isCustom ? $budgetCustomAwal : $hargaKatalog;
    $jumlahAwal = max(1, (int) old('jumlah', 1));
    $totalAwal = $hargaSatuanAwal * $jumlahAwal;
    $bisaQrisAwal = $totalAwal >= $minimalQris;
    $metodeBayarAwal = old('metode_pembayaran', $bisaQrisAwal ? 'qris' : 'tf');
    if ($metodeBayarAwal === 'qris' && !$bisaQrisAwal) {
        $metodeBayarAwal = 'tf';
    }
@endphp

<section style="padding: 40px 0 70px; background: #fff6f8;">
    <div class="container" style="max-width: 680px; margin: auto; background: #fff; padding: 28px; border-radius: 18px; border: 1px solid #f2dce3;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; margin-bottom: 8px;">
            <h1 style="font-family: 'Playfair Display', serif; color: #62434f; margin: 0;">
                {{ $isCustom ? 'Pesan Custom Buket' : 'Form Pemesanan Online' }}
            </h1>
            <a href="{{ route('orders.riwayat') }}"
               style="font-size: 12px; font-weight: 700; color: #b85879; text-decoration: none; background: #fff0f4; padding: 7px 12px; border-radius: 8px; border: 1px solid #f0cbd6;">
                Riwayat Pesanan
            </a>
        </div>

        <p style="font-size: 13px; color: #866e78; margin-bottom: 20px;">
            Bisa pesan online atau datang ke toko. Untuk custom buket bisa isi form di bawah atau langsung chat
            <a id="link-wa-atas" href="https://wa.me/{{ $waAdminNumber }}" target="_blank" rel="noopener" style="color: #b85879; font-weight: 700;">WhatsApp Admin</a>.
        </p>

        @if (session('success'))
            <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 12px 14px; border-radius: 10px; margin-bottom: 16px; font-size: 13px;">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 14px; border-radius: 10px; margin-bottom: 16px; font-size: 13px;">
                <strong>Periksa kembali isian form:</strong>
                <ul style="margin: 6px 0 0 18px; padding: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="form-pemesanan" action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @if ($produk && !$isCustom)
                <input type="hidden" name="product_id" value="{{ $produk->id }}">
                <div style="background: #fff0f4; padding: 12px 14px; border-radius: 10px; margin-bottom: 16px; font-size: 13px; color: #62434f;">
                    <strong>Produk:</strong> {{ $produk->nama_produk }} — Rp{{ number_format($hargaKatalog, 0, ',', '.') }}
                </div>
            @endif

            <input type="hidden" name="is_custom" value="{{ $isCustom ? 1 : 0 }}">

            @if ($isCustom)
                <div style="margin-bottom: 14px;">
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #62434f; margin-bottom: 5px;">Budget / Harga yang Diajukan per Buket (Rp) *</label>
                    <input type="text" inputmode="numeric" id="budget_custom" name="budget_custom"
                           value="{{ old('budget_custom') }}" required placeholder="Contoh: 400000"
                           style="width: 100%; padding: 10px 12px; border: 1px solid #e7ccd4; border-radius: 10px;">
                    <small style="display: block; margin-top: 4px; font-size: 12px; color: #866e78;">
                        Masukkan angka saja atau pakai pemisah ribuan, contoh: 400000 atau 400.000.
                    </small>
                </div>
            @endif

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #62434f; margin-bottom: 5px;">Nama *</label>
                <input type="text" id="nama_penerima" name="nama_penerima" value="{{ old('nama_penerima') }}" required
                       style="width: 100%; padding: 10px 12px; border: 1px solid #e7ccd4; border-radius: 10px;">
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #62434f; margin-bottom: 5px;">No. HP *</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" required
                       style="width: 100%; padding: 10px 12px; border: 1px solid #e7ccd4; border-radius: 10px;">
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #62434f; margin-bottom: 5px;">Alamat *</label>
                <textarea name="alamat" rows="2" required
                          style="width: 100%; padding: 10px 12px; border: 1px solid #e7ccd4; border-radius: 10px;">{{ old('alamat') }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #62434f; margin-bottom: 5px;">Metode Pemesanan *</label>
                    <select name="metode_penerimaan" required style="width: 100%; padding: 10px 12px; border: 1px solid #e7ccd4; border-radius: 10px;">
                        <option value="online" {{ old('metode_penerimaan') === 'online' ? 'selected' : '' }}>Online</option>
                        <option value="toko" {{ old('metode_penerimaan') === 'toko' ? 'selected' : '' }}>Datang ke Toko</option>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #62434f; margin-bottom: 5px;">Jumlah *</label>
                    <input type="number" id="jumlah" name="jumlah" min="1" value="{{ $jumlahAwal }}" required
                           style="width: 100%; padding: 10px 12px; border: 1px solid #e7ccd4; border-radius: 10px;">
                </div>
            </div>

            <div style="background: #fff9fb; border: 1px dashed #e5b8c6; padding: 12px 14px; border-radius: 10px; margin-bottom: 14px; font-size: 13px; color: #62434f;">
                Estimasi Total: <strong id="estimasi-total">Rp{{ number_format($totalAwal, 0, ',', '.') }}</strong>
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #62434f; margin-bottom: 5px;">Jadwal Pengambilan *</label>
                <input type="datetime-local" name="jadwal_pesanan" value="{{ old('jadwal_pesanan') }}" required
                       style="width: 100%; padding: 10px 12px; border: 1px solid #e7ccd4; border-radius: 10px; background: #fffafa;">
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #62434f; margin-bottom: 5px;">Metode Pembayaran *</label>
                <select id="metode_pembayaran" name="metode_pembayaran" required
                        style="width: 100%; padding: 10px 12px; border: 1px solid #e7ccd4; border-radius: 10px;">
                    <option id="opt-qris" value="qris" {{ $metodeBayarAwal === 'qris' ? 'selected' : '' }} {{ $bisaQrisAwal ? '' : 'disabled' }}>
                        QRIS (Min. pembelian Rp500.000)
                    </option>
                    <option value="tf" {{ $metodeBayarAwal === 'tf' ? 'selected' : '' }}>
                        TF (Rekening Toko / Pemilik)
                    </option>
                    <option value="cash" {{ $metodeBayarAwal === 'cash' ? 'selected' : '' }}>
                        Tunai
                    </option>
                </select>
                <small id="catatan-syarat-qris" style="display: block; margin-top: 6px; font-size: 12px; color: #9d174d;">
                    @if (!$bisaQrisAwal)
                        QRIS hanya bisa digunakan untuk total pembelian minimal Rp500.000. Silakan pilih TF atau Tunai.
                    @endif
                </small>
            </div>

            <div id="info-qris" style="display: none; background: #fff8fa; border: 1px solid #f0cbd6; padding: 14px; border-radius: 12px; margin-bottom: 14px; font-size: 13px; color: #62434f;">
                <p style="margin: 0 0 8px; font-weight: 700;">Scan Barcode QRIS di Bawah Ini:</p>
                <img src="{{ asset('images/qris-toko.png') }}" alt="Barcode QRIS Rich Gallery"
                     style="max-width: 220px; width: 100%; height: auto; border-radius: 8px; border: 1px solid #ead2da; display: block; margin-bottom: 8px;">
                <p style="margin: 0; font-size: 12px; color: #866e78;">
                    Nominal wajib dibayar: <strong id="nominal-qris">Rp{{ number_format($totalAwal, 0, ',', '.') }}</strong>. Setelah scan & bayar, unggah bukti pembayaran di bawah.
                </p>
            </div>

            <div id="info-tf" style="display: none; background: #fff8fa; border: 1px solid #f0cbd6; padding: 14px; border-radius: 12px; margin-bottom: 14px; font-size: 13px; color: #62434f;">
                <p style="margin: 0 0 6px; font-weight: 700;">Informasi Transfer Bank (TF):</p>
                <p style="margin: 0 0 4px;">Bank BCA — <strong>1234567890</strong> a.n. <strong>Rich Gallery</strong></p>
                <p style="margin: 0; font-size: 12px; color: #866e78;">
                    Silakan transfer sesuai total pesanan, lalu unggah bukti pembayaran di kolom di bawah ini.
                </p>
            </div>

            <div id="info-cash" style="display: none; background: #fff8fa; border: 1px solid #f0cbd6; padding: 14px; border-radius: 12px; margin-bottom: 14px; font-size: 13px; color: #62434f;">
                <p style="margin: 0; font-weight: 700;">Pembayaran Tunai (Cash)</p>
                <p style="margin: 4px 0 0; font-size: 12px; color: #866e78;">
                    Pembayaran tunai dilakukan saat pengambilan/pengantaran sesuai jadwal pesanan.
                </p>
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #62434f; margin-bottom: 5px;">Bukti Pembayaran (Opsional untuk QRIS / TF)</label>
                <input type="file" name="bukti_pembayaran" accept="image/*"
                       style="width: 100%; padding: 8px 10px; border: 1px solid #e7ccd4; border-radius: 10px; background: #fffafa;">
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #62434f; margin-bottom: 5px;">
                    {{ $isCustom ? 'Detail Custom Buket *' : 'Catatan' }}
                </label>
                <textarea id="catatan" name="catatan" rows="2" {{ $isCustom ? 'required' : '' }}
                          placeholder="Tulis detail custom atau catatan pesanan..."
                          style="width: 100%; padding: 10px 12px; border: 1px solid #e7ccd4; border-radius: 10px;">{{ old('catatan') }}</textarea>
            </div>

            <button type="submit" style="width: 100%; border: 0; background: #b85879; color: #fff; padding: 13px; border-radius: 10px; font-weight: 700; cursor: pointer;">
                Kirim Pesanan
            </button>

            @if ($isCustom)
                <a id="btn-wa-custom" href="https://wa.me/{{ $waAdminNumber }}" target="_blank" rel="noopener"
                   style="display: block; text-align: center; margin-top: 10px; width: 100%; background: #ecfdf5; border: 1px solid #86efac; color: #166534; padding: 11px; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none;">
                    Diskusi Custom via WhatsApp Admin
                </a>
            @endif
        </form>
    </div>
</section>

<script>
(function () {
    const hargaKatalog = {{ json_encode($hargaKatalog) }};
    const isCustom = {{ json_encode((bool) $isCustom) }};
    const minimalQris = {{ json_encode($minimalQris) }};
    const waAdminNumber = {{ json_encode($waAdminNumber) }};

    const formEl = document.getElementById('form-pemesanan');
    const budgetCustomInput = document.getElementById('budget_custom');
    const namaInput = document.getElementById('nama_penerima');
    const catatanInput = document.getElementById('catatan');
    const jumlahInput = document.getElementById('jumlah');
    const selectBayar = document.getElementById('metode_pembayaran');
    const optQris = document.getElementById('opt-qris');
    const catatanQris = document.getElementById('catatan-syarat-qris');
    const estimasiEl = document.getElementById('estimasi-total');
    const nominalQrisEl = document.getElementById('nominal-qris');
    const btnWaCustom = document.getElementById('btn-wa-custom');
    const linkWaAtas = document.getElementById('link-wa-atas');

    const boxQris = document.getElementById('info-qris');
    const boxTf = document.getElementById('info-tf');
    const boxCash = document.getElementById('info-cash');

    function parseAngkaBersih(nilai) {
        const digits = String(nilai || '').replace(/[^\d]/g, '');
        return digits ? parseInt(digits, 10) : 0;
    }

    function formatRupiah(angka) {
        return 'Rp' + Math.round(angka).toLocaleString('id-ID');
    }

    function updateWaLink(qty, total) {
        const nama = namaInput ? namaInput.value.trim() : '';
        const catatan = catatanInput ? catatanInput.value.trim() : '';
        const lines = [
            'Halo Admin Rich Gallery, saya ingin diskusi custom buket.',
            nama ? `Nama: ${nama}` : null,
            `Jumlah: ${qty}`,
            `Estimasi Budget: ${formatRupiah(total)}`,
            catatan ? `Detail: ${catatan}` : null,
        ].filter(Boolean);

        const waUrl = `https://wa.me/${waAdminNumber}?text=${encodeURIComponent(lines.join('\n'))}`;
        if (btnWaCustom) btnWaCustom.href = waUrl;
        if (linkWaAtas && isCustom) linkWaAtas.href = waUrl;
    }

    function sinkronFormPembayaran() {
        const qty = Math.max(1, parseInt(jumlahInput.value || '1', 10));
        const budgetCustom = budgetCustomInput ? parseAngkaBersih(budgetCustomInput.value) : 0;
        const hargaSatuan = isCustom ? budgetCustom : hargaKatalog;
        const total = hargaSatuan * qty;
        const bolehQris = total >= minimalQris;

        if (estimasiEl) {
            estimasiEl.textContent = formatRupiah(total);
        }
        if (nominalQrisEl) {
            nominalQrisEl.textContent = formatRupiah(total);
        }

        optQris.disabled = !bolehQris;
        if (!bolehQris && selectBayar.value === 'qris') {
            selectBayar.value = 'tf';
        }

        catatanQris.textContent = bolehQris
            ? 'Nominal sudah memenuhi syarat QRIS (min. Rp500.000).'
            : 'QRIS hanya bisa digunakan untuk total pembelian minimal Rp500.000. Silakan pilih TF atau Tunai.';

        const metode = selectBayar.value;
        boxQris.style.display = (metode === 'qris' && bolehQris) ? 'block' : 'none';
        boxTf.style.display = metode === 'tf' ? 'block' : 'none';
        boxCash.style.display = metode === 'cash' ? 'block' : 'none';

        updateWaLink(qty, total);
    }

    if (formEl && budgetCustomInput) {
        formEl.addEventListener('submit', function () {
            budgetCustomInput.value = String(parseAngkaBersih(budgetCustomInput.value));
        });
    }

    jumlahInput.addEventListener('input', sinkronFormPembayaran);
    selectBayar.addEventListener('change', sinkronFormPembayaran);
    if (budgetCustomInput) budgetCustomInput.addEventListener('input', sinkronFormPembayaran);
    if (namaInput) namaInput.addEventListener('input', sinkronFormPembayaran);
    if (catatanInput) catatanInput.addEventListener('input', sinkronFormPembayaran);
    sinkronFormPembayaran();
})();
</script>
@endsection