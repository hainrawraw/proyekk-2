<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Halaman /kategori -> langsung kirim semua produk dari tabel products (urut sesuai inisial/abjad)
    public function kategori(Request $request)
    {
        $kategori = $request->query('kategori');
        $produks = Product::where('aktif', 1)->orderBy('nama_produk', 'asc')->get();

        return view('pelanggan.kategori', compact('produks', 'kategori'));
    }

    // Halaman /produk -> katalog & filter kategori (urut sesuai inisial/abjad)
    public function katalog(Request $request)
    {
        $kategori = $request->query('kategori');
        $produks = Product::where('aktif', 1)->orderBy('nama_produk', 'asc')->get();

        return view('pelanggan.produk', compact('produks', 'kategori'));
    }

    // Halaman /produk/{id} -> detail produk
    public function detail($id)
    {
        $produk = Product::findOrFail($id);

        return view('pelanggan.produk-detail', compact('produk'));
    }

    // CRUD Admin: /admin/products
    public function index()
    {
        $produks = Product::latest('id')->get();
        return view('admin.products.index', compact('produks'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'nullable|string|max:100',
            'deskripsi'   => 'nullable|string',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'aktif'       => 'nullable|boolean',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('produk', 'public');
        }

        $validated['aktif'] = $request->has('aktif') ? 1 : 1;

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $produk = Product::findOrFail($id);
        return view('admin.products.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $produk = Product::findOrFail($id);

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'nullable|string|max:100',
            'deskripsi'   => 'nullable|string',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'aktif'       => 'nullable|boolean',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($produk->foto && Storage::disk('public')->exists($produk->foto)) {
                Storage::disk('public')->delete($produk->foto);
            }
            $validated['foto'] = $request->file('foto')->store('produk', 'public');
        }

        $validated['aktif'] = $request->has('aktif') ? 1 : 0;

        $produk->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $produk = Product::findOrFail($id);

        if ($produk->foto && Storage::disk('public')->exists($produk->foto)) {
            Storage::disk('public')->delete($produk->foto);
        }

        $produk->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}