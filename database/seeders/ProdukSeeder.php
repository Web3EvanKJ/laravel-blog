<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("tb_kategori")->insert([
            [
                "nama_kategori"=>"Elektronik",
                "deskripsi"=>"barang elektronik dengan kualitas baik"
            ],
            [
                "nama_kategori"=>"Rumah Tangga",
                "deskripsi"=>"barang rumah tangga dengan kualitas mantab"
            ],
        ]);

        DB::table("tb_produk")->insert([
            [
            "kode_produk"=>"A0001",
            "nama_produk"=>"Smart TV",
            "harga"=>"1500000",
            "deskripsi_produk"=>"ini adalah deskripsi",
            "stok"=>100,
            "kategori_id"=>1,
            "created_at"=>now()
        ],
            [
            "kode_produk"=>"A0002",
            "nama_produk"=>"Charger",
            "harga"=>"2000000",
            "deskripsi_produk"=>"ini adalah deskripsi",
            "stok"=>100,
            "kategori_id"=>1,
            "created_at"=>now()
        ],
            [
            "kode_produk"=>"A0003",
            "nama_produk"=>"Sapu",
            "harga"=>"50000",
            "deskripsi_produk"=>"ini adalah deskripsi",
            "stok"=>50,
            "kategori_id"=>2,
            "created_at"=>now()
        ],
        ]);
    }
}
