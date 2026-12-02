<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Rich Gallery</title>
    <style>
        body { font-family: Arial, sans-serif; background: #faf7f9; color: #222; margin: 0; padding: 24px; }
        .container { max-width: 860px; margin: 0 auto; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px; }
        .btn { display: inline-block; padding: 9px 16px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; }
        .btn-primary { background: #be185d; color: #fff; }
        .btn-secondary { background: #fff; color: #333; border: 1px solid #ddd; }
        .alert-success { background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; }
        .card { background: #fff; border: 1px solid #ece6ea; border-radius: 14px; padding: 20px; margin-bottom: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.03); }
        .card-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; border-bottom: 1px solid #f1ecf0; padding-bottom: 12px; margin-bottom: 14px; flex-wrap: wrap; }
        .badge { padding: 6px 12px; border-radius: 999px; font-size: 13px; font-weight: 700; }
        .st-antrian { background: #fef3c7; color: #92400e; }
        .st-diterima { background: #dbeafe; color: #1e40af; }
        .st-dibuat { background: #ede9fe; color: #5b21b6; }
        .st-kendala { background: #fee2e2; color: #991b1b; }
        .pay-badge { font-size: 12px; padding: 4px 10px; border-radius: 6px; background: #f3f4f6; color: #374151; font-weight: 600; }
        .grid-info { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 10px; font-size: 14px; margin-bottom: 14px; }
        .steps { display: flex; gap: 8px; margin-top: 10px; }
        .step { flex: 1; text-align: center; padding: 8px 6px; border-radius: 8px; font-size: 12px; font-weight: 600; background: #f3f4f6; color: #6b7280; }
        .step.active { background: #fce7f3; color: #9d174d; border: 1px solid #f9a8d4; }
        .kendala-box { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-top: 10px; }
    </style>
</head>
<body>
@php
    $labelStatus = [
        'dalam_antrian' => ['text' => 'Pesanan dalam antrian', 'class' => 'st-antrian', 'step' => 1],
        'diterima'      => ['text' => 'Pesanan diterima',      'class' => 'st-diterima', 'step' => 2],
        'dibuat'        => ['text' => 'Pesanan dibuat',        'class' => 'st-dibuat', 'step' => 3],
        'ada_kendala'   => ['text' => 'Pesanan ada kendala',   'class' => 'st-kendala', 'step' => 0],
    ];

    $labelBayar = [
        'menunggu_pembayaran'  => 'Menunggu Pembayaran',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'berhasil'            => 'Pembayaran Berhasil',
        'ditolak'             => 'Pembayaran Ditolak',
    ];
@endphp

<div class="container">
    <div class="top-bar">
        <div>
            <h2 style="margin: 0;">Riwayat Pesanan Saya</h2>
            <small style="color: #666;">Pantau status pesanan dan pembayaran kamu di perangkat ini</small>
        </div>
        <div style="display: flex; gap: 8px;">
            <a href="{{ url('/kategori') }}" class="btn btn-secondary">Katalog Produk</a>
            <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Buat Pesanan Baru</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @forelse ($orders as $order)
        @php
            $infoStatus = $labelStatus[$order->status] ?? [
                'text' => $order->status,
                'class' => 'st-antrian',
                'step' => 1,
            ];
            $payment = $order->payment;
            $statusBayarText = $payment
                ? ($labelBayar[$payment->status] ?? $payment->status)
                : 'Belum ada data pembayaran';
        @endphp

        <div class="card">
            <div class="card-head">
                <div>
                    <strong>Pesanan #{{ $order->id }}</strong>
                    <span style="color: #777; font-size: 13px; margin-left: 8px;">
                        Jadwal: {{ $order->jadwal_pesanan }}
                    </span>
                </div>
                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                    <span class="pay-badge">
                        Pembayaran: {{ $statusBayarText }}
                        @if($payment && $payment->metode_pembayaran)
                            ({{ strtoupper($payment->metode_pembayaran) }})
                        @endif
                    </span>
                    <span class="badge {{ $infoStatus['class'] }}">
                        {{ $infoStatus['text'] }}
                    </span>
                </div>
            </div>

            <div class="grid-info">
                <div>
                    <strong>Produk / Buket:</strong><br>
                    {{ optional($order->product)->nama_produk ?? optional($order->product)->name ?? 'Custom Buket' }}
                    (x{{ $order->jumlah }})
                </div>
                <div>
                    <strong>Penerima:</strong><br>
                    {{ $order->nama_penerima }} ({{ $order->no_hp }})
                </div>
                <div>
                    <strong>Penerimaan & Alamat:</strong><br>
                    {{ $order->metode_penerimaan }} — {{ $order->alamat }}
                </div>
                <div>
                    <strong>Total Pembayaran:</strong><br>
                    Rp {{ number_format($payment->jumlah_bayar ?? 0, 0, ',', '.') }}
                </div>
            </div>

            @if ($order->status === 'ada_kendala')
                <div class="kendala-box">
                    <strong>Ada kendala pada pesanan:</strong>
                    {{ $order->catatan ?? 'Penjual sedang menindaklanjuti kendala pada pesanan ini.' }}
                </div>
            @else
                <div class="steps">
                    <div class="step {{ $infoStatus['step'] >= 1 ? 'active' : '' }}">1. Dalam Antrian</div>
                    <div class="step {{ $infoStatus['step'] >= 2 ? 'active' : '' }}">2. Diterima</div>
                    <div class="step {{ $infoStatus['step'] >= 3 ? 'active' : '' }}">3. Sedang Dibuat</div>
                    <div class="step {{ $infoStatus['step'] >= 3 ? 'active' : '' }}">4. Siap Diambil</div>
                
                </div>
            @endif

            @if ($order->catatan && $order->status !== 'ada_kendala')
                <p style="font-size: 13px; color: #555; margin: 12px 0 0;">
                    <strong>Catatan:</strong> {{ $order->catatan }}
                </p>
            @endif
        </div>
    @empty
        <div class="card" style="text-align: center; padding: 36px;">
            <p style="margin-top: 0; color: #555;">Belum ada riwayat pesanan di browser ini.</p>
            <a href="{{ route('orders.create') }}" class="btn btn-primary">Pesan Sekarang</a>
        </div>
    @endforelse
</div>
</body>
</html>