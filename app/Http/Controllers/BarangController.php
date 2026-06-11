<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangGallery;
use App\Models\TipeProduk;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // 1. Menampilkan semua list stok barang di Dashboard Admin
    public function index()
    {
        $barangs = Barang::with('tipeProduk', 'galleries')->get();
        
        // Import transaksis untuk dashboard tab
        $transaksis = \App\Models\Transaksi::with('transaksiDetails.barang')->orderBy('tanggal_transaksi', 'desc')->get();
        
        return view('barang.index', compact('barangs', 'transaksis'));
    }

    // 2. Menampilkan halaman form tambah barang baru
    public function create()
    {
        $tipeProduks = TipeProduk::all();
        return view('barang.create', compact('tipeProduks'));
    }

    // 3. Menyimpan data barang baru langsung ke folder public/img
    public function store(Request $request)
    {
        $request->validate([
            // Validasi input form
            'tipe_produk_id' => 'required',
            'nama_barang'    => 'required',
            'harga'          => 'required|numeric',
            'stok'           => 'required|numeric',
            'deskripsi'      => 'nullable',
            'gambar'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->all();

        // Logika upload gambar utama langsung ke public/img
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaGambar = time() . '_' . $file->getClientOriginalName();
            
            // Memindahkan file fisik ke folder public/img
            $file->move(public_path('img'), $namaGambar);
            $data['gambar'] = $namaGambar;
        }

        $barang = Barang::create($data);

        // Upload multiple gallery images
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $image) {
                $namaGallery = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('img'), $namaGallery);
                
                BarangGallery::create([
                    'barang_id' => $barang->id,
                    'gambar' => $namaGallery
                ]);
            }
        }

        return redirect()->route('katalog')->with('success', 'Barang elektronik berhasil ditambahkan!');
    }

    // 4. Menampilkan halaman form edit stok/harga barang
    public function edit($id)
    {
        $barang = Barang::with('galleries')->findOrFail($id);
        $tipeProduks = TipeProduk::all();
        return view('barang.edit', compact('barang', 'tipeProduks'));
    }

    // 4.5 Menampilkan detail produk dengan carousel gallery
    public function show($id)
    {
        $barang = Barang::with('tipeProduk', 'galleries')->findOrFail($id);
        return view('barang.show', compact('barang'));
    }

    // 5. Memperbarui data barang dan mengganti gambar di public/img
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        
        $request->validate([
            'tipe_produk_id' => 'required',
            'nama_barang'    => 'required',
            'harga'          => 'required|numeric',
            'stok'           => 'required|numeric',
            'deskripsi'      => 'nullable',
            'gambar'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->all();

        // Logika ganti gambar utama di folder public/img
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama dari public/img jika filenya ada
            if ($barang->gambar && file_exists(public_path('img/' . $barang->gambar))) {
                unlink(public_path('img/' . $barang->gambar));
            }

            $file = $request->file('gambar');
            $namaGambar = time() . '_' . $file->getClientOriginalName();
            
            // Pindahkan gambar baru ke public/img
            $file->move(public_path('img'), $namaGambar);
            $data['gambar'] = $namaGambar;
        }

        $barang->update($data);

        // Upload additional gallery images
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $image) {
                $namaGallery = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('img'), $namaGallery);
                
                BarangGallery::create([
                    'barang_id' => $barang->id,
                    'gambar' => $namaGallery
                ]);
            }
        }

        return redirect()->route('katalog')->with('success', 'Stok barang berhasil diperbarui!');
    }

    // 6. Menghapus barang beserta file gambarnya di public/img
    public function destroy($id)
    {
        $barang = Barang::with('galleries')->findOrFail($id);
        
        // Hapus file gambar utama dari folder public/img
        if ($barang->gambar && file_exists(public_path('img/' . $barang->gambar))) {
            unlink(public_path('img/' . $barang->gambar));
        }

        // Hapus semua gallery images
        foreach ($barang->galleries as $gallery) {
            if (file_exists(public_path('img/' . $gallery->gambar))) {
                unlink(public_path('img/' . $gallery->gambar));
            }
            $gallery->delete();
        }
        
        $barang->delete();

        return redirect()->route('katalog')->with('success', 'Barang berhasil dihapus!');
    }

    // 7. Menghapus satu gambar gallery
    public function deleteGalleryImage($galleryId)
    {
        $gallery = BarangGallery::findOrFail($galleryId);
        $barangId = $gallery->barang_id;

        if (file_exists(public_path('img/' . $gallery->gambar))) {
            unlink(public_path('img/' . $gallery->gambar));
        }
        $gallery->delete();

        return redirect()->route('barang.edit', $barangId)->with('success', 'Gambar berhasil dihapus!');
    }
}
