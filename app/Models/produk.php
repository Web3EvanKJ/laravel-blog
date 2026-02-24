<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class produk extends Model
{
    // initialize table produk
    protected $table = "tb_produk";    

    // initialize primary key
    protected $primaryKey = "id_produk";

    // initialize data yang dapat diisi
    // protected $fillable = ["nama_produk", "harga", "stok"];

    // initialize data yang tidak boleh diisi
    protected $guarded = ["id_produk"];
}
