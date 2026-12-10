<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Validator;

class OrderController extends Controller
{
    public function create(Request $request)
    {
        $produk = $request->filled('product_id')
            ? Product::findOrFail($request->query('product_id'))
            : null;

        $isCustom = $request->boolean('custom') || is_null($produk);

        return view('pelanggan.orders.create', compact('produk', 'isCustom'));
    }

    public function store(Request $request)
    {
        if ($request->has('budget_custom')) {
            $cleanedBudget = preg_replace('/[^\d]/', '', (string) $request->input('budget_custom'));
            $request->merge([
                'budget_custom' => $cleanedBudget !== '' ? (int) $cleanedBudget : null,
            ]);
        }

        $validated = $request->validate([
            'product_id'        => 'nullable|exists:products,id',
            'is_custom'         => 'nullable|boolean',
            'budget_custom'     => 'nullable|numeric|min:0',
            'jumlah'            => 'required|integer|min:1',
            'nama_penerima'     => 'required|string|max:255',
            'no_hp'             => 'required|string|max:30',
            'alamat'            => 'required|string',
            'metode_penerimaan' => 'required|in:online,toko,ambil_sendiri,diantar',
            'jadwal_pesanan'    => 'required|date',
            'metode_pembayaran' => 'required|in:qris,tf,tunai,cash',
            'bukti_pembayaran'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'catatan'           => 'nullable|string',
        ]);

        $produk = !empty($validated['product_id'])
            ? Product::findOrFail($validated['product_id'])
            : null;

        $isCustom = !empty($validated['is_custom']) || is_null($produk);
        $jumlah = (int) $validated['jumlah'];
        $budgetCustom = (float) ($validated['budget_custom'] ?? 0);
        $hargaSatuan = $isCustom
            ? $budgetCustom
            : ($produk ? (float) $produk->harga : 0);
        $totalHarga = $hargaSatuan * $jumlah;
        $minimalQris = 500000;

        validator($validated, [])->after(function (Validator $validator) use ($validated, $isCustom, $budgetCustom, $totalHarga, $minimalQris) {
            if ($isCustom && $budgetCustom <= 0) {
                $validator->errors()->add(
                    'budget_custom',
                    'Silakan isi nominal budget/harga yang diajukan untuk pesanan custom.'
                );
            }

            if (($validated['metode_pembayaran'] ?? null) === 'qris' && $totalHarga < $minimalQris) {
                $validator->errors()->add(
                    'metode_pembayaran',
                    'QRIS hanya dapat digunakan untuk total pembelian minimal Rp500.000.'
                );
            }
        })->validate();

        $catatan = trim((string) ($validated['catatan'] ?? ''));
        if ($isCustom) {
            $infoBudget = 'Budget Rp' . number_format($hargaSatuan, 0, ',', '.');
            $detail = $catatan !== '' ? $catatan : 'Pesanan custom buket';
            $catatan = "[CUSTOM] {$infoBudget} — {$detail}";
        }

        $buktiPath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $buktiPath = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
        }

        $order = Order::create([
            'product_id'        => (!$isCustom && $produk) ? $produk->id : null,
            'jumlah'            => $jumlah,
            'nama_penerima'     => $validated['nama_penerima'],
            'no_hp'             => $validated['no_hp'],
            'alamat'            => $validated['alamat'],
            'metode_penerimaan' => $validated['metode_penerimaan'],
            'jadwal_pesanan'    => $validated['jadwal_pesanan'],
            'status'            => 'dalam_antrian',
            'catatan'           => $catatan !== '' ? $catatan : null,
        ]);

        $statusPembayaran = $buktiPath ? 'menunggu_verifikasi' : 'menunggu_pembayaran';

        Payment::create([
            'order_id'          => $order->id,
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'jumlah_bayar'      => $totalHarga,
            'bukti_pembayaran'  => $buktiPath,
            'status'            => $statusPembayaran,
        ]);

        $ids = collect(session('riwayat_order_ids', []))->push($order->id)->unique()->values()->all();
        session(['riwayat_order_ids' => $ids]);

        return redirect()->route('orders.riwayat')->with('success', 'Pesanan berhasil disimpan.');
    }

    public function riwayat()
    {
        $ids = session('riwayat_order_ids', []);

        $orders = Order::with(['product', 'payment'])
            ->whereIn('id', $ids)
            ->latest('id')
            ->get();

        return view('pelanggan.orders.riwayat', compact('orders'));
    }
}