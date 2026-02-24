@extends("layouts.master")

@section("konten")
<h1>Daftar Product</h1>
<hr>
<a href="product/create" type="button" class="btn btn-primary mb-4">Tambah Data</a>

<div class="alert alert-primary">
  <b>Nama Toko: </b> {{ $data_toko["nama_toko"] }}
  <br>
  <b>Alamat Toko: </b> {{ $data_toko["alamat"]}}
  <br>
  <b>Tipe Toko: </b> {{ $data_toko["type"] }}
  <br>
</div>
@if (session("message"))
<div class="alert alert-primary">{{session("message")}}</div>


@endif

<div class="card">
  <div class="card-header">Product List</div>
  <form class="d-flex">
    <div class="d-flex gap-2">
      @if (Request()->keyword != "")
      <a href="/product" class="btn btn-info">Reset</a>
      @endif
      <input name="keyword" class="form-control me-2" type="search" placeholder="Cari data product" aria-label="Search"
        value="{{ Request()->keyword }}">
      <button class="btn btn-outline-success" type="submit">Search</button>

    </div>
  </form>
  <div class="card-body">
    <table class="table table-bordered">
      <thead>
        <tr>
          <th scope="col">No</th>
          <th scope="col">Nama Produk</th>
          <th scope="col">Kategori</th>
          <th scope="col">Harga</th>
          <th scope="col">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($data_produk as $item)
        <tr>
          <th scope="row">{{ $loop->iteration }}</th>
          <td>{{ $item["nama_produk"] }}</td>
          <td>{{ $item["nama_kategori"] }}</td>
          <td>{{ $item["harga"] }}</td>
          <td>
            <!-- Button trigger modal -->
            <button type="button" class="btn btn-danger" data-bs-toggle="modal"
              data-bs-target="#hapus{{ $item->id_produk }}">
              Hapus
            </button>

            <a href="/product/{{ $item->id_produk }}/edit" class="btn btn-warning mb-4">Edit Data</a>
            <a href="/product/{{ $item->id_produk }}" class="btn btn-info mb-4">Detail</a>
          </td>
        </tr>
        @empty
        <td colspan="5" class="text-center">Data yang anda cari tidak ada</td>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@foreach ($data_produk as $item)
<div class="modal fade" id="hapus{{ $item->id_produk }}" data-bs-backdrop="static" data-bs-keyboard="false"
  tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="/product/{{ $item->id_produk }}" method="POST" class="modal-content">
      @csrf
      @method("DELETE")
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Konfirmasi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Apakah anda yakin ingin menghapus produk {{ $item->nama_produk }} ?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger">Hapus Data</button>
      </div>
    </form>
  </div>
</div>

@endforeach

@endsection