@extends("layouts.master")

@section("konten")
<h1>Detail Product</h1>
<hr>

<div class="card">
    <div class="card-header">Detail Product</div>

    <div class="card-body">
        <img src="https://placehold.co/600x400" class="img-fluid" alt="">
        <p>Nama Produk: {{$produk->nama_produk}}</p>
        <p>Harga Produk: Rp.{{$produk->harga}}</p>
        <p>Deskripsi Produk: {{$produk->deskripsi_produk}}</p>
        <p>Kategori Produk: Barang Elektronik</p>
        <p>Stok Produk: Tersedia 3</p>
        <a href="/product" class="btn btn-primary">Kembali ke halaman Produk</a>
    </div>
</div>
@endsection