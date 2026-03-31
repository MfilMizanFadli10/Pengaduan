@extends('layouts.app')

@section('content')

<style>
body {
    background: #f4f7fb;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 10px;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.2);
}

.table-custom {
    background: white;
    border-radius: 10px;
    overflow: hidden;
}

.table thead {
    background: #0d6efd;
    color: white;
}
</style>

<!-- CONTENT -->
<div class="content">

<h3 class="mb-4">Buat Pengaduan</h3>

<!-- FORM -->
<div class="card p-4 shadow mb-4">

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

<form method="POST" action="/pengaduan" enctype="multipart/form-data">
@csrf

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
<label>Judul</label>
<input type="text" name="judul" class="form-control" required>
</div>

<div class="mb-3">
<label>Bidang</label>
<select name="bidang_id" class="form-control" required>
<option value="">-- Pilih Bidang --</option>

@foreach($bidangs as $bidang)
<option value="{{ $bidang->id }}">{{ $bidang->nama }}</option>
@endforeach

</select>
</div>

<div class="mb-3">
<label>Isi</label>
<textarea name="isi" class="form-control" required></textarea>
</div>

<div class="mb-3">
<label>Foto</label>
<input type="file" name="foto" class="form-control">
</div>

<button class="btn btn-primary w-100">Kirim</button>

</form>

</div>

<!-- TABEL -->
<div class="table-custom p-4 shadow">

<h5 class="mb-3">Daftar Pengaduan</h5>

<table class="table table-bordered">
<thead>
<tr>
<th>No</th>
<th>Nama</th>
<th>Judul</th>
<th>Bidang</th>
<th>Isi</th>
<th>Foto</th>
</tr>
</thead>

<tbody>

@foreach($pengaduans as $key => $p)
<tr>
<td>{{ $key+1 }}</td>
<td>{{ $p->nama }}</td>
<td>{{ $p->judul }}</td>
<td>{{ $p->bidang->nama ?? '-' }}</td>
<td>{{ $p->isi }}</td>
<td>
@if($p->foto)
<img src="{{ asset('storage/'.$p->foto) }}" width="80">
@else
-
@endif
</td>
</tr>
@endforeach

</tbody>
</table>

</div>

</div>

@endsection