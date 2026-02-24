<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;


class ProdukController extends Controller
{
    public function index(Request $request) {
        $data_toko = [
            "nama_toko"=>"Makmur Jaya Abadi",
            "alamat"=>"Bondowoso, Jawa Timur",
            "type"=>"ruko"
        ];

        $search = $request->keyword;

        // query untuk mengambil semua data yang berada di tb_produk (Eloquent ORM)
        // $data_produk = produk::get(); 
        $data_produk = produk::when($search, function($query, $search){
            return $query->where("nama_produk", "like", "%{$search}%");
        })
        ->join("tb_kategori", "tb_produk.kategori_id","=", "tb_kategori.id_kategori")
        ->get(); 
        // $query_builder = DB::table("tb_produk")->get(); // sama tapi query builder
        // dd($query_builder);
        return view("pages.produk.show", [
            "data_toko"=>$data_toko,
            "data_produk"=>$data_produk,
        ]);
    }

    public function create() {
        return view("pages.produk.add");
    }

    public function store(Request $request) {

    // validasi input 
        $request->validate([
            'nama_produk'=>"required|min:8|max:12",
            'harga_produk'=>"required",
            'deskripsi'=>"required",
        ], [
            "nama_produk.min"=>"nama produk minimal 8 karakter",
            "nama_produk.max"=>"nama produk maksimal 12 karakter",
            "nama_produk.required"=>"nama produk wajib diisi",
            "harga_produk.required"=>"harga produk wajib diisi",
            "deskripsi.required"=>"deskripsi wajib diisi",
        ]);
    // query tambah data
        produk::create([
            "nama_produk"=>$request->nama_produk,
            "harga"=>$request->harga_produk,
            "deskripsi_produk"=>$request->deskripsi,
            "kategori_id"=>"1",
        ]);

        // redirect ke halaman /product dengan pesan
        return redirect("/product")->with("message", "berhasil menambahkan data");
    }

    public function show($id) {

        // elequnt ORM
        $data = produk::findOrFail($id);

        // query builder
        // DB::table("tb_produk")->where("id_produk", $id)->firstOrFail();

        return view("pages.produk.detail", [
            "produk"=>$data,
        ]);
    }

    public function edit($id) {
        // elequnt ORM
        $data = produk::findOrFail($id);

        return view("pages.produk.edit", [
            "data"=>$data
        ]);
    }

    public function update($id, Request $request) {
            // validasi input 
        $request->validate([
            'nama_produk'=>"required|min:8",
            'harga_produk'=>"required",
            'deskripsi'=>"required",
        ], [
            "nama_produk.min"=>"nama produk minimal 8 karakter",
            "nama_produk.required"=>"nama produk wajib diisi",
            "harga_produk.required"=>"harga produk wajib diisi",
            "deskripsi.required"=>"deskripsi wajib diisi",
        ]);

        // simpan data yang di update
        produk::where("id_produk", $id)->update([
            "nama_produk"=>$request->nama_produk,
            "harga"=>$request->harga_produk,
            "deskripsi_produk"=>$request->deskripsi,
        ]);

        return redirect("/product")->with("message","data berhasil diupdate");
    }

    public function destroy($id) {
        // query untuk menghapus data di database
        produk::findOrFail($id)->delete();
        return redirect("/product")->with("message", "data berhasil dihapus");
    }
}
