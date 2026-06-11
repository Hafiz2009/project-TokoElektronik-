<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // 1. Menampilkan Halaman Keranjang Belanja
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('transaksi.cart', compact('cart'));
    }

    // 2. Menampilkan Halaman Form Pembayaran / Checkout dengan Preview Keranjang
    public function create(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('katalog')->with('error', 'Keranjang kamu masih kosong!');
        }

        return view('transaksi.create', compact('cart'));
    }

    // 2.5 Menampilkan detail transaksi yang sudah disimpan
    public function show($id)
    {
        $transaksi = Transaksi::with('transaksiDetails.barang')->findOrFail($id);
        return view('transaksi.show', compact('transaksi'));
    }

    // 3. Menyimpan Data Transaksi ke Database (PROSES DARI TOMBOL KONFIRMASI BAYAR)
    public function store(Request $request)
    {
        // Validasi input kiriman dari Form Pembelian
        $request->validate([
            'nama_pelanggan' => 'required',
            'alamat'         => 'required',
            'no_hp'          => 'required',
        ]);

        $cart = session()->get('cart', []);
        
        // Hitung total harga dari semua item di keranjang
        $totalHarga = 0;
        foreach ($cart as $details) {
            $totalHarga += $details['harga'] * $details['quantity'];
        }

        // Simpan data transaksi utama
        $transaksi = Transaksi::create([
            'user_id'           => 1,
            'nama_pelanggan'    => $request->nama_pelanggan,
            'alamat'            => $request->alamat,
            'no_hp'             => $request->no_hp,
            'tanggal_transaksi' => now(),
            'total_harga'       => $totalHarga,
            'status'            => 'pending',
        ]);

        // Simpan detail setiap barang yang dibeli
        foreach ($cart as $id => $details) {
            TransaksiDetail::create([
                'transaksi_id' => $transaksi->id,
                'barang_id'    => $id,
                'jumlah'       => $details['quantity'],
                'harga_satuan' => $details['harga'],
                'subtotal'     => $details['harga'] * $details['quantity'],
            ]);

            // Pengurangan stok produk secara otomatis di database gudang
            $barang = Barang::find($id);
            if ($barang) {
                $barang->decrement('stok', $details['quantity']);
            }
        }

        // Hapus penyimpanan keranjang belanja karena pemesanan sudah berhasil diproses
        session()->forget('cart');

        return redirect()->route('katalog')->with('success', 'Transaksi berhasil! Terima kasih sudah berbelanja.');
    }

    // 4. Fitur Tambah Barang ke Keranjang (Session)
    public function addToCart(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id'
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        $cart = session()->get('cart', []);

        if (isset($cart[$barang->id])) {
            $cart[$barang->id]['quantity']++;
        } else {
            $cart[$barang->id] = [
                "nama_barang" => $barang->nama_barang,
                "quantity"    => 1,
                "harga"       => $barang->harga,
                "gambar"      => $barang->gambar
            ];
        }

        session()->put('cart', $cart);
        
        return redirect()->route('transaksi.index')->with('success', 'Barang berhasil ditambahkan ke keranjang!');
    }

    // 4.5 Fitur Menghapus Barang dari Keranjang
    public function removeFromCart($barangId)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$barangId])) {
            unset($cart[$barangId]);
            session()->put('cart', $cart);
        }

        return redirect()->route('transaksi.index')->with('success', 'Barang berhasil dihapus dari keranjang!');
    }

    // 4.6 Fitur Update Quantity di Keranjang
    public function updateQuantity(Request $request, $barangId)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$barangId])) {
            if ($request->action == 'increase') {
                $cart[$barangId]['quantity']++;
            } elseif ($request->action == 'decrease' && $cart[$barangId]['quantity'] > 1) {
                $cart[$barangId]['quantity']--;
            }
            session()->put('cart', $cart);
        }

        return redirect()->route('transaksi.index');
    }

    // 5. Fitur Mengosongkan Semua Isi Keranjang Belanja
    public function clearCart()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Keranjang belanja berhasil dikosongkan!');
    }

    // 6. Fitur Tandai Transaksi Lunas (Pembayaran Diterima)
    public function markAsLunas($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update(['status' => 'lunas']);
        return redirect()->back()->with('success', 'Transaksi telah ditandai lunas!');
    }

    // 7. Fitur Batalkan Transaksi
    public function cancelTransaction($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        
        // Kembalikan stok semua barang yang dibeli
        foreach ($transaksi->transaksiDetails as $detail) {
            $barang = Barang::find($detail->barang_id);
            if ($barang) {
                $barang->increment('stok', $detail->jumlah);
            }
        }
        
        // Update status transaksi menjadi batal
        $transaksi->update(['status' => 'batal']);
        return redirect()->back()->with('success', 'Transaksi telah dibatalkan dan stok telah dikembalikan!');
    }
}