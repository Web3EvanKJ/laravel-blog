@extends("layouts.master")

@section("konten")
<h1>Daftar Kategori Produk</h1>
<hr>
<a href="/kategori/create" class="btn btn-primary mb-3">Tambah</a>
<h3>Tabel Kategori</h3>
<table class="table">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Nama Kategori</th>
            <th scope="col">Deskripsi</th>
            <th scope="col">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($kategori as $item)
        <tr>
            <th scope="row">{{$loop->iteration}}</th>
            <td>{{ $item->nama_kategori }}</td>
            <td>{{ $item->deskripsi }}</td>
            <td>
                <button class="btn btn-warning">Edit</button>
                <button class="btn btn-danger">Hapus</button>
            </td>
        </tr>
        @empty
        <tr>
            <th colspan="4">Data yang anda cari tidak ada</th>
        </tr>
        @endforelse


    </tbody>
</table>
@endsection