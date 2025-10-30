<?php
namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
public function dashboard()
{
    $totalProduk = Barang::count();
    $totalStok = Barang::sum('qty');
    $produkHampirHabis = Barang::where('qty', '<', 5)->count();

    // Total penjualan (dari tabel transaksi)
    $totalPenjualan = Transaksi::sum('total_harga');

    // Total barang terjual (dari tabel transaksi_detail_2401010079)
    $totalBarangTerjual = DB::table('transaksi_detail_2401010079')->sum('qty');

    // Produk terlaris (berdasarkan total qty terbanyak)
    $terlaris = DB::table('barang_2401010079')
        ->join('transaksi_detail_2401010079', 'barang_2401010079.id', '=', 'transaksi_detail_2401010079.barang_id')
        ->select('barang_2401010079.nama', DB::raw('SUM(transaksi_detail_2401010079.qty) as total_terjual'))
        ->groupBy('barang_2401010079.nama')
        ->orderByDesc('total_terjual')
        ->first();
        // 📊 Total penjualan 7 hari terakhir (dihitung dari total_harga)
    $penjualan7Hari = Transaksi::selectRaw('DATE(tanggal) as tanggal, SUM(total_harga) as total')
        ->where('tanggal', '>=', now()->subDays(6))
        ->groupBy('tanggal')
        ->orderBy('tanggal', 'asc')
        ->get();
            // Ubah jadi format untuk chart
    $tanggalLabels = $penjualan7Hari->pluck('tanggal')->map(fn($t) => \Carbon\Carbon::parse($t)->format('d M'));
    $nilaiPenjualan = $penjualan7Hari->pluck('total');
// Tambahkan di akhir sebelum return view()
$topProducts = DB::table('barang_2401010079')
    ->join('transaksi_detail_2401010079', 'barang_2401010079.id', '=', 'transaksi_detail_2401010079.barang_id')
    ->select('barang_2401010079.nama', DB::raw('SUM(transaksi_detail_2401010079.qty) as total'))
    ->groupBy('barang_2401010079.nama')
    ->orderByDesc('total')
    ->limit(5)
    ->get();

return view('dashboard', compact(
    'totalProduk',
    'totalStok',
    'produkHampirHabis',
    'totalPenjualan',
    'totalBarangTerjual',
    'terlaris',
    'topProducts', // ✅ kirim ke Blade
    'tanggalLabels',
    'nilaiPenjualan'
));
}



    public function index(Request $req)
    {
        $query = Barang::query();

        if ($req->filled('search')) $query->where('nama', 'like', '%' . $req->search . '%');
        if ($req->filled('jenis')) $query->where('jenis', $req->jenis);
        if ($req->filled('sort_by')) $query->orderBy($req->sort_by, $req->sort_dir ?? 'asc');

        $barangs = $query->paginate(10)->appends($req->query());

        return view('barang.index', compact('barangs'));
    }

    public function store(Request $req)
    {
        $data = $req->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'required|string|unique:barang_2401010079,kode',
            'jenis' => 'nullable|string',
            'ukuran' => 'nullable|string',
            'harga' => 'required|numeric',
            'qty' => 'required|integer|min:0',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($req->hasFile('gambar')) {
            $path = $req->file('gambar')->store('barang', 'public');
            $data['gambar'] = $path;
        }

        $barang = Barang::create($data);
        $this->updateStatus($barang);

        return redirect()->route('barang.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function show(Barang $barang)
    {
        return response()->json($barang);
    }

    public function update(Request $req, Barang $barang)
    {
        $data = $req->validate([
            'nama' => 'required|string|max:255',
            'kode' => ['required', 'string', Rule::unique('barang_2401010079', 'kode')->ignore($barang->id)],
            'jenis' => 'nullable|string',
            'ukuran' => 'nullable|string',
            'harga' => 'required|numeric',
            'qty' => 'required|integer|min:0',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($req->hasFile('gambar')) {
            if ($barang->gambar) {
                Storage::disk('public')->delete($barang->gambar);
            }
            $path = $req->file('gambar')->store('barang', 'public');
            $data['gambar'] = $path;
        }

        $barang->update($data);
        $this->updateStatus($barang);

        return redirect()->route('barang.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->gambar) {
            Storage::disk('public')->delete($barang->gambar);
        }
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Produk berhasil dihapus!');
    }

    protected function updateStatus(Barang $barang)
    {
        if ($barang->qty <= 0) $barang->status = 'habis';
        elseif ($barang->qty < 5) $barang->status = 'hampir_habis';
        else $barang->status = 'tersedia';
        $barang->save();
    }
}
