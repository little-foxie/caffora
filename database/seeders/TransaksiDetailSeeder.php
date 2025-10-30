<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Barang;
use App\Models\Transaksi;

class TransaksiDetailSeeder extends Seeder
{
    public function run()
    {
        // Ambil semua transaksi (asumsinya sudah ada 100 transaksi)
        $transaksis = DB::table('transaksi_2401010079')->select('id')->get();

        // Ambil semua barang ke array
        $barangs = DB::table('barang_2401010079')->select('id','harga')->get()->keyBy('id');

        if ($barangs->isEmpty()) {
            $this->command->info('Tabel barang kosong — isi dulu barang_2401010079 supaya seeder bisa berjalan.');
            return;
        }

        foreach ($transaksis as $trx) {
            // random: 1..3 items per transaksi
            $items = rand(1,3);
            for ($i=0; $i < $items; $i++) {
                // pick random barang id from keys
                $keys = $barangs->keys()->all();
                $barangId = $keys[array_rand($keys)];
                $harga = $barangs[$barangId]->harga ?? 0;
                $qty = rand(1,5);
                $subtotal = $harga * $qty;

                DB::table('transaksi_detail_2401010079')->insert([
                    'transaksi_id' => $trx->id,
                    'barang_id' => $barangId,
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // update total_harga di tabel transaksi agar konsisten (sum dari detail)
        DB::statement("
            UPDATE transaksi_2401010079 t
            JOIN (
              SELECT transaksi_id, SUM(subtotal) AS sum_sub
              FROM transaksi_detail_2401010079
              GROUP BY transaksi_id
            ) d ON t.id = d.transaksi_id
            SET t.total_harga = d.sum_sub
        ");

        $this->command->info('Seeder transaksi_detail selesai.');
    }
}
