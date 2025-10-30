<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder {
    public function run()
    {
        DB::table('barang_2401010079')->insert([
            [
                'nama'=>'Kopi Susu',
                'kode'=>'A001',
                'jenis'=>'Kopi',
                'ukuran'=>'M',
                'harga'=>15000,
                'qty'=>20,
                'status'=>'tersedia',
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'nama'=>'Teh Tarik',
                'kode'=>'A002',
                'jenis'=>'Teh',
                'ukuran'=>'L',
                'harga'=>12000,
                'qty'=>3,
                'status'=>'hampir_habis',
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
        ]);
    }
}
