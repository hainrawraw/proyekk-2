<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

class AdminViewRow implements \ArrayAccess
{
    private array $data;

    public function __construct(array $data = [])
    {
        $this->data = $data;
    }

    public function __get(string $key)
    {
        return $this->data[$key] ?? null;
    }

    public function __set(string $key, $value): void
    {
        $this->data[$key] = $value;
    }

    public function __isset(string $key): bool
    {
        return isset($this->data[$key]);
    }

    public function offsetExists($offset): bool
    {
        return isset($this->data[$offset]);
    }

    public function offsetGet($offset): mixed
    {
        return $this->data[$offset] ?? null;
    }

    public function offsetSet($offset, mixed $value): void
    {
        if ($offset === null) {
            $this->data[] = $value;
        } else {
            $this->data[$offset] = $value;
        }
    }

    public function offsetUnset($offset): void
    {
        unset($this->data[$offset]);
    }

    public function __toString(): string
    {
        return (string) ($this->data['id_pembayaran'] ?? $this->data['id'] ?? '');
    }
}

// HALAMAN UTAMA PELANGGAN
Route::get('/', function () {
    return view('pelanggan.home');
})->name('home');

// HALAMAN KATEGORI (langsung kirim semua produk)
Route::get('/kategori', [ProductController::class, 'kategori'])
    ->name('kategori');

// HALAMAN KATALOG PRODUK
Route::get('/produk', [ProductController::class, 'katalog'])
    ->name('produk');

// DETAIL PRODUK
Route::get('/produk/{id}', [ProductController::class, 'detail'])
    ->whereNumber('id')
    ->name('produk.detail');

// HALAMAN LOGIN KHUSUS ADMIN
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

// PROSES LOGIN ADMIN
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// REGISTRASI (sementara dipertahankan)
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

// DASHBOARD ADMIN
Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware('auth')->name('dashboard');

// LOGOUT ADMIN
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// PEMESANAN & RIWAYAT PELANGGAN
Route::get('/pesan', [OrderController::class, 'create'])->name('orders.create');
Route::post('/pesan', [OrderController::class, 'store'])->name('orders.store');
Route::get('/riwayat-pesanan', [OrderController::class, 'riwayat'])->name('orders.riwayat');

// VARIABEL GLOBAL SIDEBAR ADMIN
View::composer('admin.partials.sidebar', function ($view) {
    $pendingPaymentCount = Payment::where('status', 'menunggu_verifikasi')->count();
    $view->with('pendingPaymentCount', $pendingPaymentCount);
});

// HELPER PENYESUAIAN FIELD ORDER UNTUK VIEW PESANAN
$mapOrderForAdminView = function ($order) {
    $id = $order->id_pesanan ?? $order->id;
    $scheduleRaw = $order->tgl_waktu_delivery_pickup
        ?? $order->jadwal_pesanan
        ?? $order->tanggal_ambil
        ?? $order->created_at;

    $latestPayment = ($order->relationLoaded('payment') && $order->payment)
        ? $order->payment
        : (method_exists($order, 'payment') && $order->payment
            ? $order->payment
            : (method_exists($order, 'payments')
                ? $order->payments->sortByDesc('id')->first()
                : (method_exists($order, 'pembayaran') ? $order->pembayaran->sortByDesc('id')->first() : null)));

    $product = ($order->relationLoaded('product') && $order->product)
        ? $order->product
        : (method_exists($order, 'product') ? $order->product : null);

    $qty = (int) ($order->jumlah ?? 1);
    $noteText = (string) ($order->catatan ?? $order->notes ?? '');

    $isCustom = is_null($order->product_id ?? null)
        || (bool) ($order->is_custom ?? false)
        || str_contains(strtoupper($noteText), '[CUSTOM]');

    $productTotal = $product ? ((float) $product->harga * max(1, $qty)) : 0.0;
    $paymentAmount = (float) ($latestPayment->jumlah_bayar ?? 0);

    $extractedNoteAmount = 0.0;
    if ($paymentAmount <= 0 && preg_match('/(\d{1,3}(?:[.,]\d{3})+|\d{5,})/', $noteText, $matches)) {
        $cleaned = preg_replace('/[^\d]/', '', $matches[1]);
        $extractedNoteAmount = (float) $cleaned;
    }

    $computedAmount = $paymentAmount > 0
        ? $paymentAmount
        : ($productTotal > 0 ? $productTotal : $extractedNoteAmount);

    $rawPaymentStatus = $latestPayment->status ?? $order->status_pembayaran ?? null;
    $normalizedPaymentStatus = match (true) {
        in_array($rawPaymentStatus, ['menunggu_verifikasi', 'menunggu_pembayaran', 'pending', 'Pending', 'Menunggu Verifikasi'], true) => 'Pending',
        in_array($rawPaymentStatus, ['terverifikasi', 'lunas', 'paid', 'Lunas', 'Terverifikasi'], true) => 'Lunas',
        in_array($rawPaymentStatus, ['ditolak', 'rejected', 'Ditolak'], true) => 'Ditolak',
        default => $rawPaymentStatus ?: 'Belum ada pembayaran',
    };

    $rawOrderStatus = $order->status ?? $order->status_pesanan ?? 'Menunggu Konfirmasi';
    $normalizedOrderStatus = match ($rawOrderStatus) {
        'dalam_antrian', 'menunggu', 'menunggu_konfirmasi', 'Menunggu Konfirmasi' => 'Menunggu Konfirmasi',
        'diproses', 'dibuat', 'Diproses', 'Dibuat', 'Diproses/Dibuat' => 'Diproses/Dibuat',
        'siap_dikirim', 'siap_diambil', 'Siap Dikirim', 'Siap Diambil', 'Siap Dikirim / Siap Diambil' => 'Siap Dikirim / Siap Diambil',
        'selesai', 'Selesai' => 'Selesai',
        'batal', 'dibatalkan', 'Batal', 'Dibatalkan' => 'Dibatalkan',
        default => $rawOrderStatus,
    };

    $deliveryMethod = $order->metode_penerimaan ?? $order->lokasi_kirim ?? '-';
    $isDelivery = str_contains(strtolower((string) $deliveryMethod), 'antar')
        || str_contains(strtolower((string) $deliveryMethod), 'kirim')
        || str_contains(strtolower((string) $deliveryMethod), 'diantar');

    $jenisLabel = $isCustom
        ? 'Custom Buket'
        : ($product->nama_produk ?? ('Buket Katalog (' . $qty . 'x)'));

    $budget = $computedAmount > 0
        ? $computedAmount
        : ($order->budget_buket ?? $order->budget ?? $order->total_harga ?? 0);
    $total = $computedAmount > 0
        ? $computedAmount
        : ($order->total_harga ?? $order->total ?? $budget);

    return new AdminViewRow([
        'id' => $id,
        'id_pesanan' => $id,
        'kode_pesanan' => $order->kode_pesanan ?? ('RG-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT)),
        'created_at' => $order->created_at,
        'nama_pelanggan' => $order->nama_penerima ?? $order->nama_pelanggan ?? 'Pelanggan',
        'no_hp_pelanggan' => $order->no_hp ?? $order->no_hp_pelanggan ?? $order->telepon ?? '-',
        'email_pelanggan' => $order->email ?? $order->email_pelanggan ?? '-',
        'alamat_pelanggan' => $order->alamat ?? $order->alamat_pelanggan ?? '-',
        'jenis_pesanan' => $jenisLabel,
        'budget_buket' => $budget,
        'ongkir_doi' => $order->ongkir_doi ?? $order->ongkir ?? null,
        'total_harga' => $total,
        'total_pesanan' => $total,
        'tema_pilihan' => $order->tema_pilihan ?? $order->tema ?? null,
        'catatan' => $order->catatan ?? $order->notes ?? null,
        'tgl_waktu_delivery_pickup' => $scheduleRaw,
        'lokasi_kirim' => $deliveryMethod,
        'is_delivery' => $isDelivery,
        'is_custom' => $isCustom,
        'metode_pembayaran' => $latestPayment->metode_pembayaran ?? $order->metode_pembayaran ?? ($latestPayment->metode ?? null),
        'status_pembayaran' => $normalizedPaymentStatus,
        'status_pesanan' => $normalizedOrderStatus,
        'pembayaran' => collect(),
        'raw_payment' => $latestPayment,
    ]);
};

$setPaymentStatus = function (Payment $payment, string $desiredGroup): void {
    $candidatesByGroup = match ($desiredGroup) {
        'approved' => ['terverifikasi', 'lunas', 'paid', 'diterima', 'verified', 'approved', 'sukses', 'berhasil'],
        'rejected' => ['ditolak', 'rejected', 'gagal', 'failed', 'batal'],
        default => ['menunggu_verifikasi', 'menunggu_pembayaran', 'pending', 'menunggu'],
    };

    $allowedValues = [];
    try {
        $colType = DB::selectOne("SHOW COLUMNS FROM `payments` LIKE 'status'");
        if ($colType && isset($colType->Type) && preg_match("/^enum\((.+)\)$/i", (string) $colType->Type, $matches)) {
            preg_match_all("/'((?:\\\\'|[^'])*)'/", $matches[1], $enumMatches);
            $allowedValues = array_map(fn ($v) => stripcslashes($v), $enumMatches[1] ?? []);
        }
    } catch (\Throwable) {
        $allowedValues = [];
    }

    if (!empty($allowedValues)) {
        foreach ($candidatesByGroup as $candidate) {
            foreach ($allowedValues as $allowed) {
                if (strcasecmp($candidate, $allowed) === 0) {
                    $payment->status = $allowed;
                    return;
                }
            }
        }
        $payment->status = $allowedValues[0];
        return;
    }

    $payment->status = $candidatesByGroup[0];
};

// PENGELOLAAN ADMIN
Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () use ($mapOrderForAdminView, $setPaymentStatus) {
        Route::get('/dashboard', function () {
            return redirect()->route('dashboard');
        })->name('dashboard');

        Route::get('/dashboard/data', function (Request $request) {
            $dateKey = $request->query('date', now()->toDateString());
            $defaultLimit = 12;

            $ordersThisMonth = Order::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count();

            $pendingPayments = Payment::with('order')
                ->where('status', 'menunggu_verifikasi')
                ->latest('id')
                ->get()
                ->map(function ($payment) {
                    return [
                        'order' => $payment->order->kode_pesanan ?? ('Order #' . $payment->order_id),
                        'customer' => $payment->order->nama_penerima ?? 'Pelanggan',
                        'amount' => (float) ($payment->jumlah_bayar ?? 0),
                    ];
                });

            $monthlyRevenue = Payment::whereIn('status', ['terverifikasi', 'lunas', 'diterima', 'paid'])
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->sum('jumlah_bayar');

            $scheduleColumn = Schema::hasColumn('orders', 'jadwal_pesanan')
                ? 'jadwal_pesanan'
                : (Schema::hasColumn('orders', 'tanggal_ambil') ? 'tanggal_ambil' : 'created_at');

            $schedule = Order::whereDate($scheduleColumn, $dateKey)
                ->orderBy($scheduleColumn)
                ->get()
                ->map(function ($order) use ($scheduleColumn) {
                    $dt = $order->{$scheduleColumn} ?? null;
                    return [
                        'time' => $dt ? Carbon::parse($dt)->format('H:i') : '-',
                        'order' => $order->kode_pesanan ?? ('Order #' . $order->id),
                        'customer' => $order->nama_penerima ?? $order->nama_pelanggan ?? 'Pelanggan',
                        'type' => $order->metode_penerimaan ?? (($order->is_custom ?? false) ? 'Custom' : 'Katalog'),
                        'status' => $order->status ?? $order->status_pesanan ?? 'dalam_antrian',
                        'location' => $order->alamat ?? $order->alamat_pelanggan ?? '',
                    ];
                });

            $usedOnSelectedDate = $schedule->count();

            return response()->json([
                'stats' => [
                    'orders_this_month' => $ordersThisMonth,
                    'pending_payments' => $pendingPayments->count(),
                    'monthly_revenue' => (float) $monthlyRevenue,
                ],
                'quota' => [
                    'used' => $usedOnSelectedDate,
                    'limit' => $defaultLimit,
                    'default_limit' => $defaultLimit,
                ],
                'calendar' => [
                    'orders' => [$dateKey => $usedOnSelectedDate],
                    'quotas' => [],
                ],
                'schedule' => $schedule,
                'pending_payments' => $pendingPayments,
            ]);
        })->name('dashboard.data');

        Route::put('/dashboard/quota', function (Request $request) {
            $request->validate([
                'date' => 'required|date',
                'max_kuota' => 'required|integer|min:0|max:1000',
            ]);

            return response()->json([
                'message' => 'Kuota harian diperbarui untuk sesi ini (belum tersimpan permanen ke tabel kuota).',
            ]);
        })->name('dashboard.quota.update');

        Route::get('/search', function (Request $request) {
            $q = trim((string) $request->query('q', ''));
            if ($q === '') {
                return response()->json([]);
            }

            $products = Product::where('nama_produk', 'like', "%{$q}%")
                ->limit(5)
                ->get()
                ->map(fn ($p) => [
                    'label' => $p->nama_produk,
                    'type' => 'Produk',
                    'detail' => 'Rp ' . number_format((float) $p->harga, 0, ',', '.'),
                    'url' => route('admin.products.edit', $p->id),
                ]);

            return response()->json($products->values());
        })->name('search');

        Route::get('/notifications', function () {
            $pendingPayments = Payment::with('order')
                ->where('status', 'menunggu_verifikasi')
                ->latest('id')
                ->limit(10)
                ->get()
                ->map(fn ($payment) => [
                    'title' => 'Pembayaran Menunggu Verifikasi',
                    'message' => ($payment->order->nama_penerima ?? 'Pelanggan') . ' · Rp ' . number_format((float) ($payment->jumlah_bayar ?? 0), 0, ',', '.'),
                    'timestamp' => optional($payment->created_at)->toIso8601String() ?? now()->toIso8601String(),
                    'url' => url('/admin/pembayaran'),
                ]);

            return response()->json([
                'total' => $pendingPayments->count(),
                'items' => $pendingPayments->values(),
            ]);
        })->name('notifications');

        Route::get('/pesanan', function (Request $request) use ($mapOrderForAdminView) {
            $filters = [
                'status' => $request->query('status', 'all'),
                'q' => trim((string) $request->query('q', '')),
                'date' => $request->query('date', 'all'),
                'payment' => $request->query('payment', 'all'),
            ];

            $allMapped = Order::with(['product', 'payment'])
                ->latest('id')
                ->get()
                ->map($mapOrderForAdminView);

            $counts = [
                'all' => $allMapped->count(),
                'waiting' => $allMapped->where('status_pesanan', 'Menunggu Konfirmasi')->count(),
                'processing' => $allMapped->where('status_pesanan', 'Diproses/Dibuat')->count(),
                'ready' => $allMapped->where('status_pesanan', 'Siap Dikirim / Siap Diambil')->count(),
                'completed' => $allMapped->where('status_pesanan', 'Selesai')->count(),
            ];

            $filtered = $allMapped->filter(function ($item) use ($filters) {
                if ($filters['status'] === 'waiting' && $item->status_pesanan !== 'Menunggu Konfirmasi') {
                    return false;
                }
                if ($filters['status'] === 'processing' && $item->status_pesanan !== 'Diproses/Dibuat') {
                    return false;
                }
                if ($filters['status'] === 'ready' && $item->status_pesanan !== 'Siap Dikirim / Siap Diambil') {
                    return false;
                }
                if ($filters['status'] === 'completed' && $item->status_pesanan !== 'Selesai') {
                    return false;
                }

                if ($filters['q'] !== '') {
                    $needle = mb_strtolower($filters['q']);
                    $haystack = mb_strtolower(
                        ($item->kode_pesanan ?? '') . ' ' .
                        ($item->id ?? '') . ' ' .
                        ($item->nama_pelanggan ?? '') . ' ' .
                        ($item->no_hp_pelanggan ?? '')
                    );
                    if (!str_contains($haystack, $needle)) {
                        return false;
                    }
                }

                if ($filters['payment'] === 'pending' && $item->status_pembayaran !== 'Pending') {
                    return false;
                }
                if ($filters['payment'] === 'paid' && $item->status_pembayaran !== 'Lunas') {
                    return false;
                }
                if ($filters['payment'] === 'rejected' && $item->status_pembayaran !== 'Ditolak') {
                    return false;
                }

                if ($filters['date'] !== 'all' && $item->tgl_waktu_delivery_pickup) {
                    $dt = Carbon::parse($item->tgl_waktu_delivery_pickup);
                    if ($filters['date'] === 'today' && !$dt->isToday()) {
                        return false;
                    }
                    if ($filters['date'] === 'next7' && ($dt->lt(now()->startOfDay()) || $dt->gt(now()->addDays(7)->endOfDay()))) {
                        return false;
                    }
                    if ($filters['date'] === 'this_month' && (!$dt->isSameMonth(now()) || !$dt->isSameYear(now()))) {
                        return false;
                    }
                }

                return true;
            })->values();

            $perPage = 15;
            $page = max(1, (int) $request->query('page', 1));
            $orders = new LengthAwarePaginator(
                $filtered->forPage($page, $perPage)->values(),
                $filtered->count(),
                $perPage,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );

            return view('admin.pesanan', compact('orders', 'counts', 'filters'));
        })->name('pesanan.index');

        Route::get('/pesanan/export', function () use ($mapOrderForAdminView) {
            $orders = Order::with(['product', 'payment'])
                ->latest('id')
                ->get()
                ->map($mapOrderForAdminView);

            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="pesanan-' . now()->format('Y-m-d') . '.csv"',
            ];

            $callback = function () use ($orders) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
                fputcsv($file, ['Kode Pesanan', 'Pelanggan', 'Jenis Pesanan', 'Total', 'Status Pembayaran', 'Status Pesanan']);

                foreach ($orders as $order) {
                    fputcsv($file, [
                        $order->kode_pesanan,
                        $order->nama_pelanggan,
                        $order->jenis_pesanan,
                        $order->total_harga,
                        $order->status_pembayaran,
                        $order->status_pesanan,
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        })->name('pesanan.export');

        Route::get('/pesanan/{id}', function ($id) use ($mapOrderForAdminView) {
            $orderModel = Order::with(['product', 'payment'])->findOrFail($id);
            $mapped = $mapOrderForAdminView($orderModel);
            $payment = $mapped->raw_payment;

            return response()->json([
                'data' => [
                    'id' => $mapped->id,
                    'code' => $mapped->kode_pesanan,
                    'customer' => [
                        'name' => $mapped->nama_pelanggan,
                        'email' => $mapped->email_pelanggan,
                        'phone' => $mapped->no_hp_pelanggan,
                        'address' => $mapped->alamat_pelanggan,
                    ],
                    'type' => $mapped->jenis_pesanan,
                    'location' => $mapped->lokasi_kirim,
                    'delivery_at' => $mapped->tgl_waktu_delivery_pickup ? Carbon::parse($mapped->tgl_waktu_delivery_pickup)->toIso8601String() : now()->toIso8601String(),
                    'status' => $mapped->status_pesanan,
                    'payment_status' => $mapped->status_pembayaran,
                    'is_delivery' => $mapped->is_delivery,
                    'is_custom' => $mapped->is_custom,
                    'budget' => (float) $mapped->budget_buket,
                    'total' => (float) $mapped->total_harga,
                    'theme' => $mapped->tema_pilihan,
                    'notes' => $mapped->catatan,
                    'composition' => [],
                    'payment' => $payment ? [
                        'method' => $payment->metode_pembayaran ?? $payment->metode ?? '-',
                        'amount' => (float) ($payment->jumlah_bayar ?? 0),
                        'balance' => max(0, (float) $mapped->total_harga - (float) ($payment->jumlah_bayar ?? 0)),
                        'is_cash' => in_array(strtolower((string) ($payment->metode_pembayaran ?? $payment->metode ?? '')), ['cash', 'tunai', 'tunai di toko'], true),
                        'history' => [],
                        'can_record_deposit' => false,
                        'can_record_settlement' => false,
                        'deposit_amount' => round((float) $mapped->total_harga * 0.5, 2),
                    ] : null,
                ],
            ]);
        })->name('pesanan.show');

        Route::put('/pesanan/{id}/status', function (Request $request, $id) {
            $request->validate([
                'status' => 'required|string|max:100',
            ]);

            $order = Order::findOrFail($id);
            $newStatus = $request->input('status');

            if (Schema::hasColumn('orders', 'status_pesanan')) {
                $order->status_pesanan = $newStatus;
            }
            if (Schema::hasColumn('orders', 'status')) {
                $order->status = match ($newStatus) {
                    'Menunggu Konfirmasi' => 'menunggu_konfirmasi',
                    'Diproses/Dibuat' => 'diproses',
                    'Siap Dikirim / Siap Diambil' => 'siap_dikirim',
                    'Selesai' => 'selesai',
                    default => $newStatus,
                };
            }
            $order->save();

            return response()->json([
                'message' => 'Status pesanan berhasil diperbarui.',
            ]);
        })->name('pesanan.status.update');

        Route::put('/pesanan/{id}/komposisi', function (Request $request, $id) {
            $order = Order::findOrFail($id);
            $items = $request->input('items', []);

            return response()->json([
                'message' => 'Komposisi diterima (belum ada tabel komposisi khusus di skema database).',
                'composition' => $items,
            ]);
        })->name('pesanan.composition.update');

        $isProductAvailable = function ($product): bool {
            if (Schema::hasColumn('products', 'status_ketersediaan') && !is_null($product->status_ketersediaan)) {
                $val = strtolower(trim((string) $product->status_ketersediaan));
                if (in_array($val, ['tidak tersedia', 'tidak_tersedia', 'unavailable', 'habis', '0', 'false'], true)) {
                    return false;
                }
                if (in_array($val, ['tersedia', 'available', '1', 'true'], true)) {
                    return true;
                }
            }
            $stok = (int) ($product->stok ?? $product->jumlah_stok ?? $product->stock ?? 0);
            return $stok > 0;
        };

        $normalizeCategory = function (?string $raw): string {
            $clean = preg_replace('/\s+/', ' ', trim((string) $raw));
            if ($clean === '') {
                return '';
            }
            $lower = mb_strtolower($clean);
            if ($lower === 'money bouqet' || $lower === 'money bouquet') {
                return 'Money Bouquet';
            }
            return $clean;
        };

        $resolvePhotoUrl = function ($fotoRaw): ?string {
            if (!$fotoRaw) {
                return null;
            }
            $path = trim((string) $fotoRaw);
            if ($path === '') {
                return null;
            }
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            $cleanPath = ltrim(preg_replace('#^(storage/|public/)#', '', $path), '/');
            $basename = basename($cleanPath);

            if (file_exists(public_path('images/' . $cleanPath))) {
                return asset('images/' . $cleanPath);
            }
            if ($basename !== '' && file_exists(public_path('images/' . $basename))) {
                return asset('images/' . $basename);
            }
            if (file_exists(public_path($cleanPath))) {
                return asset($cleanPath);
            }
            if (file_exists(public_path($path))) {
                return asset($path);
            }
            if (file_exists(public_path('storage/' . $cleanPath))) {
                return asset('storage/' . $cleanPath);
            }

            return asset('images/' . ($basename !== '' ? $basename : $cleanPath));
        };

        $katalogHandler = function (Request $request) use ($isProductAvailable, $normalizeCategory, $resolvePhotoUrl) {
            $filters = [
                'q'            => trim((string) $request->query('q', '')),
                'category'     => $request->query('category', $request->query('kategori', '')),
                'kategori'     => $request->query('kategori', $request->query('category', '')),
                'availability' => $request->query('availability', $request->query('status', '')),
                'status'       => $request->query('status', $request->query('availability', '')),
            ];

            $allProducts = Product::latest('id')->get();

            $availableCount = $allProducts->filter($isProductAvailable)->count();
            $unavailableCount = $allProducts->count() - $availableCount;

            $summary = [
                'total'          => $allProducts->count(),
                'total_products' => $allProducts->count(),
                'available'      => $availableCount,
                'tersedia'       => $availableCount,
                'unavailable'    => $unavailableCount,
                'out_of_stock'   => $unavailableCount,
                'habis'          => $unavailableCount,
                'low_stock'      => $allProducts->where('stok', '>', 0)->where('stok', '<=', 5)->count(),
                'stok_menipis'   => $allProducts->where('stok', '>', 0)->where('stok', '<=', 5)->count(),
            ];

            $categories = $allProducts
                ->map(fn ($item) => $normalizeCategory($item->kategori ?? $item->category ?? null))
                ->filter(fn ($cat) => $cat !== '')
                ->unique(fn ($cat) => mb_strtolower($cat))
                ->values();

            if ($categories->isEmpty()) {
                $categories = collect(['Fresh Flowers', 'Artificial Flowers', 'Bouquet Snack', 'Graduation', 'Hot Air Balon']);
            }

            $products = $allProducts->filter(function ($item) use ($filters, $isProductAvailable, $normalizeCategory) {
                if ($filters['q'] !== '') {
                    $needle = mb_strtolower($filters['q']);
                    $name = mb_strtolower((string) ($item->nama_produk ?? $item->nama ?? ''));
                    $desc = mb_strtolower((string) ($item->deskripsi ?? ''));
                    if (!str_contains($name, $needle) && !str_contains($desc, $needle)) {
                        return false;
                    }
                }

                $cat = $normalizeCategory((string) ($filters['category'] ?? ''));
                if ($cat !== '' && mb_strtolower($cat) !== 'all') {
                    $itemCat = $normalizeCategory((string) ($item->kategori ?? $item->category ?? ''));
                    if (mb_strtolower($itemCat) !== mb_strtolower($cat)) {
                        return false;
                    }
                }

                $avail = $filters['availability'] ?? '';
                $isAvail = $isProductAvailable($item);
                $stok = (int) ($item->stok ?? $item->jumlah_stok ?? $item->stock ?? 0);

                if (in_array($avail, ['available', 'tersedia', 'in_stock'], true) && !$isAvail) {
                    return false;
                }
                if (in_array($avail, ['unavailable', 'habis', 'out_of_stock'], true) && $isAvail) {
                    return false;
                }
                if (in_array($avail, ['low_stock', 'menipis'], true) && ($stok <= 0 || $stok > 5)) {
                    return false;
                }

                return true;
            })->map(function ($p) use ($isProductAvailable, $normalizeCategory, $resolvePhotoUrl) {
                $stok = (int) ($p->stok ?? $p->jumlah_stok ?? $p->stock ?? 0);
                $harga = (float) ($p->harga ?? $p->price ?? 0);
                $kategori = $normalizeCategory($p->kategori ?? $p->category ?? '');
                $nama = $p->nama_produk ?? $p->nama ?? $p->name ?? 'Produk';
                $deskripsi = $p->deskripsi ?? $p->description ?? '';
                $fotoRaw = $p->foto ?? $p->gambar ?? $p->image ?? null;

                $rawType = $p->tipe_produk ?? $p->type ?? null;
                if (!$rawType) {
                    $rawType = (str_contains(strtolower($nama), 'custom') || $kategori === '')
                        ? 'Custom'
                        : 'Ready-stock';
                }

                $fotoUrl = $resolvePhotoUrl($fotoRaw);
                $avail = $isProductAvailable($p);

                $p->name = $nama;
                $p->title = $nama;
                $p->price = $harga;
                $p->category = $kategori;
                $p->type = $rawType;
                $p->stock = $stok;
                $p->description = $deskripsi;
                $p->available = $avail;
                $p->is_available = $avail;
                $p->photoUrl = $fotoUrl;
                $p->image_url = $fotoUrl;
                $p->updating = false;

                return $p;
            })->values();

            return view('admin.katalog', compact('products', 'summary', 'filters', 'categories'));
        };

        Route::get('/katalog', $katalogHandler)->name('katalog');
        Route::get('/katalog', $katalogHandler)->name('katalog.index');

        $saveKatalogProduct = function (Request $request, ?int $id = null) {
            $product = $id ? Product::findOrFail($id) : new Product();

            $validated = $request->validate([
                'nama_produk' => 'required|string|max:255',
                'harga'       => 'required|numeric|min:0',
                'kategori'    => 'nullable|string|max:100',
                'tipe_produk' => 'nullable|string|max:50',
                'stok'        => 'nullable|integer|min:0',
                'jumlah_stok' => 'nullable|integer|min:0',
                'deskripsi'   => 'nullable|string|max:2000',
                'status_ketersediaan' => 'nullable|string|max:50',
                'foto'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            ]);

            $stokValue = $validated['jumlah_stok'] ?? $validated['stok'] ?? $product->stok ?? 0;
            $statusText = $validated['status_ketersediaan'] ?? ((int) $stokValue > 0 ? 'Tersedia' : 'Tidak Tersedia');

            $product->nama_produk = $validated['nama_produk'];
            $product->harga = $validated['harga'];

            if (Schema::hasColumn('products', 'kategori')) {
                $product->kategori = $validated['kategori'] ?? null;
            }
            if (Schema::hasColumn('products', 'tipe_produk')) {
                $product->tipe_produk = $validated['tipe_produk'] ?? 'Ready-stock';
            }
            if (Schema::hasColumn('products', 'stok')) {
                $product->stok = (int) $stokValue;
            } elseif (Schema::hasColumn('products', 'jumlah_stok')) {
                $product->jumlah_stok = (int) $stokValue;
            }
            if (Schema::hasColumn('products', 'deskripsi')) {
                $product->deskripsi = $validated['deskripsi'] ?? null;
            }
            if (Schema::hasColumn('products', 'status_ketersediaan')) {
                $product->status_ketersediaan = $statusText;
            }
            if ($request->hasFile('foto') && Schema::hasColumn('products', 'foto')) {
                $product->foto = $request->file('foto')->store('products', 'public');
            }

            $product->save();

            $message = $id ? 'Produk katalog berhasil diperbarui.' : 'Produk katalog berhasil ditambahkan.';

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'message' => $message,
                    'product' => $product,
                ]);
            }

            return redirect()->route('admin.katalog.index')->with('success', $message);
        };

        Route::post('/katalog', fn (Request $request) => $saveKatalogProduct($request, null))
            ->name('katalog.store');

        Route::put('/katalog/{id}', fn (Request $request, int $id) => $saveKatalogProduct($request, $id))
            ->name('katalog.update');

        Route::patch('/katalog/{id}/availability', function (Request $request, int $id) {
            $request->validate([
                'available' => 'required|boolean',
            ]);

            $product = Product::findOrFail($id);
            $available = (bool) $request->boolean('available');

            if (Schema::hasColumn('products', 'status_ketersediaan')) {
                $product->status_ketersediaan = $available ? 'Tersedia' : 'Tidak Tersedia';
            }
            if (!$available && Schema::hasColumn('products', 'stok')) {
                $product->stok = 0;
            }
            $product->save();

            return response()->json([
                'message' => $available ? 'Produk ditandai tersedia.' : 'Produk ditandai tidak tersedia.',
                'product' => [
                    'id' => $product->id,
                    'available' => $available,
                ],
            ]);
        })->name('katalog.availability');

        Route::delete('/katalog/{id}', function ($id) {
            $product = Product::findOrFail($id);
            $product->delete();

            return redirect()->route('admin.katalog.index')->with('success', 'Produk katalog berhasil dihapus.');
        })->name('katalog.destroy');

        $pembayaranHandler = function (Request $request) use ($mapOrderForAdminView) {
            $rawPayments = Payment::with('order')->latest('id')->get();

            $payments = $rawPayments->map(function ($payment) use ($mapOrderForAdminView) {
                $paymentId = $payment->id_pembayaran ?? $payment->id;
                $orderModel = ($payment->relationLoaded('order') && $payment->order)
                    ? $payment->order
                    : (method_exists($payment, 'order') ? $payment->order : null);

                $amount = (float) ($payment->jumlah_bayar ?? $payment->jumlah_pada_bukti ?? $payment->nominal ?? 0);
                $orderId = $orderModel->id_pesanan ?? $orderModel->id ?? $payment->order_id ?? $paymentId;

                if ($orderModel) {
                    $mappedOrder = $mapOrderForAdminView($orderModel);
                    $totalOrder = (float) ($mappedOrder->total_harga ?? $amount);
                    $mappedOrder->total_pesanan = $totalOrder;
                } else {
                    $mappedOrder = new AdminViewRow([
                        'id' => $orderId,
                        'id_pesanan' => $orderId,
                        'kode_pesanan' => 'RG-' . str_pad((string) $orderId, 4, '0', STR_PAD_LEFT),
                        'nama_pelanggan' => $payment->nama_pelanggan ?? 'Pelanggan',
                        'no_hp_pelanggan' => $payment->no_hp_pelanggan ?? '-',
                        'total_harga' => $amount,
                        'total_pesanan' => $amount,
                    ]);
                }

                $tglUnggah = $payment->tgl_unggah
                    ?? $payment->tanggal_unggah
                    ?? $payment->created_at
                    ?? now();

                $buktiRaw = $payment->bukti_pembayaran ?? $payment->bukti ?? $payment->foto_bukti ?? null;
                $buktiUrl = null;
                $isImage = false;
                $isPdf = false;

                if ($buktiRaw) {
                    $rawStr = trim((string) $buktiRaw);
                    if ($rawStr !== '') {
                        if (str_starts_with($rawStr, 'http://') || str_starts_with($rawStr, 'https://')) {
                            $buktiUrl = $rawStr;
                        } else {
                            $cleanBukti = ltrim(preg_replace('#^(storage/|public/)#', '', $rawStr), '/');
                            $buktiUrl = asset('storage/' . $cleanBukti);
                        }

                        $ext = strtolower(pathinfo(parse_url($buktiUrl, PHP_URL_PATH) ?: $rawStr, PATHINFO_EXTENSION));
                        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'], true);
                        $isPdf = $ext === 'pdf';
                    }
                }

                $proofData = $buktiUrl ? [
                    'url' => $buktiUrl,
                    'download_url' => route('admin.pembayaran.download', ['id' => $paymentId]),
                    'is_image' => $isImage,
                    'is_pdf' => $isPdf,
                ] : null;

                return new AdminViewRow([
                    'id' => $paymentId,
                    'id_pembayaran' => $paymentId,
                    'id_pesanan' => $orderId,
                    'order_id' => $orderId,
                    'pesanan' => $mappedOrder,
                    'order' => $mappedOrder,
                    'jumlah_bayar' => $amount,
                    'jumlah_pada_bukti' => $amount,
                    'metode_pembayaran' => $payment->metode_pembayaran ?? $payment->metode ?? '-',
                    'status' => $payment->status ?? 'menunggu_verifikasi',
                    'status_verifikasi' => $payment->status_verifikasi ?? $payment->status ?? 'menunggu_verifikasi',
                    'bukti_pembayaran' => $buktiRaw,
                    'bukti_url' => $buktiUrl,
                    'proof' => $proofData,
                    'tgl_unggah' => $tglUnggah,
                    'tanggal_unggah' => $tglUnggah,
                    'catatan_admin' => $payment->catatan_admin ?? $payment->catatan ?? null,
                    'alasan_tolak' => $payment->alasan_tolak ?? null,
                    'created_at' => $payment->created_at ?? $tglUnggah,
                ]);
            })->values();

            $selectedId = $request->query('payment', $request->query('selected'));
            $selectedPayment = $selectedId
                ? ($payments->firstWhere('id', (int) $selectedId) ?? $payments->firstWhere('id_pembayaran', (int) $selectedId) ?? $payments->first())
                : $payments->first();

            $proof = $selectedPayment?->proof;

            $selectedOrderTotal = $selectedPayment
                ? (float) ($selectedPayment->pesanan->total_pesanan ?? $selectedPayment->pesanan->total_harga ?? 0)
                : 0.0;
            $selectedPaidAmount = $selectedPayment
                ? (float) ($selectedPayment->jumlah_pada_bukti ?? $selectedPayment->jumlah_bayar ?? 0)
                : 0.0;
            $amountDue = max(0.0, $selectedOrderTotal - $selectedPaidAmount);
            $amountMatches = $selectedPayment
                ? (abs($selectedOrderTotal - $selectedPaidAmount) < 1.0)
                : true;

            $pendingCount = $payments->filter(function ($item) {
                return in_array(strtolower((string) $item->status), ['menunggu_verifikasi', 'menunggu_pembayaran', 'pending'], true);
            })->count();

            $verifiedCount = $payments->filter(function ($item) {
                return in_array(strtolower((string) $item->status), ['terverifikasi', 'lunas', 'paid', 'diterima'], true);
            })->count();

            $rejectedCount = $payments->filter(function ($item) {
                return in_array(strtolower((string) $item->status), ['ditolak', 'rejected'], true);
            })->count();

            return view('admin.pembayaran', compact(
                'payments',
                'selectedPayment',
                'proof',
                'amountDue',
                'amountMatches',
                'pendingCount',
                'verifiedCount',
                'rejectedCount'
            ));
        };

        Route::get('/pembayaran', $pembayaranHandler)->name('pembayaran');
        Route::get('/pembayaran', $pembayaranHandler)->name('pembayaran.index');

        Route::get('/pembayaran/{id}/download', function (int $id) {
            $payment = Payment::findOrFail($id);
            $buktiRaw = trim((string) ($payment->bukti_pembayaran ?? $payment->bukti ?? $payment->foto_bukti ?? ''));

            if ($buktiRaw === '') {
                abort(404, 'Bukti pembayaran tidak ditemukan.');
            }

            if (str_starts_with($buktiRaw, 'http://') || str_starts_with($buktiRaw, 'https://')) {
                return redirect()->away($buktiRaw);
            }

            $cleanPath = ltrim(preg_replace('#^(storage/|public/)#', '', $buktiRaw), '/');

            $storagePath = storage_path('app/public/' . $cleanPath);
            if (is_file($storagePath)) {
                return response()->download($storagePath);
            }

            $fullPublicPath = public_path('storage/' . $cleanPath);
            if (is_file($fullPublicPath)) {
                return response()->download($fullPublicPath);
            }

            abort(404, 'File bukti pembayaran tidak ditemukan di penyimpanan.');
        })->name('pembayaran.download');

        Route::post('/pembayaran/{id}/approve', function (Request $request, int $id) use ($setPaymentStatus) {
            $payment = Payment::findOrFail($id);
            $setPaymentStatus($payment, 'approved');
            if (Schema::hasColumn('payments', 'catatan_admin') && $request->filled('catatan_admin')) {
                $payment->catatan_admin = $request->input('catatan_admin');
            }
            $payment->save();

            return redirect()
                ->route('admin.pembayaran.index', ['payment' => $payment->id])
                ->with('success', 'Pembayaran berhasil disetujui.');
        })->name('pembayaran.approve');

        Route::post('/pembayaran/{id}/reject', function (Request $request, int $id) use ($setPaymentStatus) {
            $payment = Payment::findOrFail($id);
            $setPaymentStatus($payment, 'rejected');
            if (Schema::hasColumn('payments', 'alasan_tolak') && $request->filled('alasan_tolak')) {
                $payment->alasan_tolak = $request->input('alasan_tolak');
            }
            if (Schema::hasColumn('payments', 'catatan_admin') && $request->filled('catatan_admin')) {
                $payment->catatan_admin = $request->input('catatan_admin');
            }
            $payment->save();

            return redirect()
                ->route('admin.pembayaran.index', ['payment' => $payment->id])
                ->with('success', 'Pembayaran berhasil ditolak.');
        })->name('pembayaran.reject');

        Route::post('/pembayaran/{id}/verifikasi', function (Request $request, int $id) use ($setPaymentStatus) {
            $payment = Payment::findOrFail($id);
            $action = strtolower((string) $request->input('action', $request->input('status', 'terverifikasi')));

            if (in_array($action, ['tolak', 'reject', 'ditolak', 'rejected'], true)) {
                $setPaymentStatus($payment, 'rejected');
                if (Schema::hasColumn('payments', 'alasan_tolak') && $request->filled('alasan_tolak')) {
                    $payment->alasan_tolak = $request->input('alasan_tolak');
                }
            } else {
                $setPaymentStatus($payment, 'approved');
            }

            if (Schema::hasColumn('payments', 'catatan_admin') && $request->filled('catatan_admin')) {
                $payment->catatan_admin = $request->input('catatan_admin');
            }

            $payment->save();

            return redirect()
                ->route('admin.pembayaran.index', ['payment' => $payment->id])
                ->with('success', 'Status pembayaran berhasil diperbarui.');
        })->name('pembayaran.verify');

        Route::resource('products', ProductController::class)
            ->except(['show']);
    });