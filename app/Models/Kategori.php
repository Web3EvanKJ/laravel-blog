<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    //
    protected $table = "tb_kategori";
    protected $primary_key = "id_kategori";
    protected $guarded = ["id_kategori"];
}
