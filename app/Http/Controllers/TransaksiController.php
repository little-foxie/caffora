<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $barangs = Barang::all();
        $transaksis = Transaksi::with('details.barang')->orderByDesc('id')->get();
        return view('transaksi.index', compact('barangs', 'transaksis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id.*' => 'required|exists:barang_2401010079,id',
            'qty.*' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            // buat kode transaksi unik
            $kode = 'TRX' . str_pad(Transaksi::count() + 1, 4, '0', STR_PAD_LEFT);
            $tanggal = now()->toDateString();

            // simpan transaksi utama
            $transaksi = Transaksi::create([
                'kode_transaksi' => $kode,
                'total_harga' => 0,
                'tanggal' => $tanggal,
            ]);

            $total = 0;

            foreach ($request->barang_id as $i => $barangId) {
                $barang = Barang::findOrFail($barangId);
                $qty = $request->qty[$i];
                $subtotal = $barang->harga * $qty;
                $total += $subtotal;

                // simpan detail transaksi
                TransaksiDetail::create([
                    'transaksi_id' => $transaksi->id,
                    'barang_id' => $barangId,
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                ]);

                // kurangi stok barang
                $barang->decrement('qty', $qty);
            }

            // update total harga transaksi
            $transaksi->update(['total_harga' => $total]);
        });

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan!');
    }
}
