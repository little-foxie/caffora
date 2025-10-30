<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang_2401010079';
    protected $fillable = ['nama','kode','jenis','ukuran','harga','qty','gambar','status'];
}
