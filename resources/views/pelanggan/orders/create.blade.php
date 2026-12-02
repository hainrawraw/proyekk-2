@extends('pelanggan.layouts.app')

@section('title', ($isCustom ? 'Custom Buket' : 'Pesan Online') . ' | Rich Gallery')

@section('content')
@php
    $minimalQris = 500000;
    $hargaSatuan = (!$isCustom && $produk) ? (float) $produk->harga : 0;
    $jumlahAwal = (int) old('jumlah', 1);
    $totalAwal = $hargaSatuan * max(1, $jumlahAwal);
    $bisaQrisAwal = (!$isCustom && $produk) ? ($totalAwal >= $minimalQris) : false;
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
            Bisa pesan online atau datang ke toko. Untuk custom buket bisa juga chat
            <a href="https://wa.me/6287870221507" target="_blank" rel="noopener" style="color: #b85879; font-weight: 700;">WhatsApp</a>.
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

        <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @if ($produk)
                <input type="hidden" name="product_id" value="{{ $produk->id }}">
                <div style="background: #fff0f4; padding: 12px 14px; border-radius: 10px; margin-bottom: 16px; font-size: 13px; color: #62434f;">
                    <strong>Produk:</strong> {{ $produk->nama_produk }} — Rp{{ number_format($hargaSatuan, 0, ',', '.') }}
                </div>
            @endif

            <input type="hidden" name="is_custom" value="{{ $isCustom ? 1 : 0 }}">

            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 13px; font-weight: 700; color: #62434f; margin-bottom: 5px;">Nama *</label>
                <input type="text" name="nama_penerima" value="{{ old('nama_penerima') }}" required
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
                @if (!$isCustom && $produk)
                    Estimasi Total: <strong id="estimasi-total">Rp{{ number_format($totalAwal, 0, ',', '.') }}</strong>
                @else
                    Estimasi Total: <strong>Disesuaikan setelah detail custom buket dikonfirmasi</strong>
                @endif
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

            {{-- Info Barcode QRIS (muncul saat QRIS dipilih & >= 500k) --}}
            <div id="info-qris" style="display: none; background: #fff8fa; border: 1px solid #f0cbd6; padding: 14px; border-radius: 12px; margin-bottom: 14px; font-size: 13px; color: #62434f;">
                <p style="margin: 0 0 8px; font-weight: 700;">Scan Barcode QRIS di Bawah Ini:</p>
                <img src="{{ asset('images/qris-toko.png') }}" alt="Barcode QRIS Rich Gallery"
                     style="max-width: 220px; width: 100%; height: auto; border-radius: 8px; border: 1px solid #ead2da; display: block; margin-bottom: 8px;">
                <p style="margin: 0; font-size: 12px; color: #866e78;">
                    Nominal wajib dibayar: <strong id="nominal-qris">Rp{{ number_format($totalAwal, 0, ',', '.') }}</strong>. Setelah scan & bayar, unggah bukti pembayaran di bawah.
                </p>
            </div>

            {{-- Info Rekening TF (muncul saat TF dipilih) --}}
            <div id="info-tf" style="display: none; background: #fff8fa; border: 1px solid #f0cbd6; padding: 14px; border-radius: 12px; margin-bottom: 14px; font-size: 13px; color: #62434f;">
                <p style="margin: 0 0 6px; font-weight: 700;">Informasi Transfer Bank (TF):</p>
                <p style="margin: 0 0 4px;">Bank BCA — <strong>1234567890</strong> a.n. <strong>Rich Gallery</strong></p>
                <p style="margin: 0; font-size: 12px; color: #866e78;">
                    Silakan transfer sesuai total pesanan, lalu unggah bukti pembayaran di kolom di bawah ini.
                </p>
            </div>

            {{-- Info Tunai (muncul saat Cash dipilih) --}}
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
                <textarea name="catatan" rows="2" {{ $isCustom ? 'required' : '' }}
                          placeholder="Tulis detail custom atau catatan pesanan..."
                          style="width: 100%; padding: 10px 12px; border: 1px solid #e7ccd4; border-radius: 10px;">{{ old('catatan') }}</textarea>
            </div>

            <button type="submit" style="width: 100%; border: 0; background: #b85879; color: #fff; padding: 13px; border-radius: 10px; font-weight: 700; cursor: pointer;">
                Kirim Pesanan
            </button>
        </form>
    </div>
</section>

<script>
(function () {
    const hargaSatuan = {{ json_encode($hargaSatuan) }};
    const isCustom = {{ json_encode((bool) $isCustom) }};
    const minimalQris = {{ json_encode($minimalQris) }};

    const jumlahInput = document.getElementById('jumlah');
    const selectBayar = document.getElementById('metode_pembayaran');
    const optQris = document.getElementById('opt-qris');
    const catatanQris = document.getElementById('catatan-syarat-qris');
    const estimasiEl = document.getElementById('estimasi-total');
    const nominalQrisEl = document.getElementById('nominal-qris');

    const boxQris = document.getElementById('info-qris');
    const boxTf = document.getElementById('info-tf');
    const boxCash = document.getElementById('info-cash');

    function formatRupiah(angka) {
        return 'Rp' + Math.round(angka).toLocaleString('id-ID');
    }

    function sinkronFormPembayaran() {
        const qty = Math.max(1, parseInt(jumlahInput.value || '1', 10));
        const total = (!isCustom && hargaSatuan > 0) ? (hargaSatuan * qty) : 0;
        const bolehQris = (!isCustom && hargaSatuan > 0) ? (total >= minimalQris) : false;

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
    }

    jumlahInput.addEventListener('input', sinkronFormPembayaran);
    selectBayar.addEventListener('change', sinkronFormPembayaran);
    sinkronFormPembayaran();
})();
</script>
@endsection