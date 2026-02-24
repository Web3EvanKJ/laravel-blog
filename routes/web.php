<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get("/about", function () {
    $data = [
        "nama"=>"evan",
        "umur"=>"20",
        "alamat"=>"new",
    ];
    return view("pages.about", $data);
});

Route::get("/about/{id}", function ($id) {
    return view("pages.detail", [
        "nomor"=>$id
    ]);
});

Route::view("/contact", "pages.contact" );


Route::get("/product", [ProdukController::class, "index"]); // read data menampilkan data
Route::get("/product/create", [ProdukController::class, "create"]);
Route::post("/product", [ProdukController::class, "store"]); // receive data dari form /product/create

Route::get("product/{id}", [ProdukController::class, "show"]); // menampilkan detail

Route::get("/product/{id}/edit", [ProdukController::class, "edit"]); // page untuk input data yg diupdate
Route::put("/product/{id}", [ProdukController::class, "update"]); // route yang receive data form

Route::delete("/product/{id}", [ProdukController::class, "destroy"]);

Route::resource("kategori", KategoriController::class); // membuat routing menggunakan resource