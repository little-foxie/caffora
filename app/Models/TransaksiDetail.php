<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiDetail extends Model
{
    use HasFactory;
 protected $table = 'transaksi_detail_2401010079';
protected $fillable = ['transaksi_id', 'barang_id', 'qty', 'subtotal'];


    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
