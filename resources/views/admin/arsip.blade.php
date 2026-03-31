@extends('layouts.admin')

@section('content')
<div class="container mt-4">

<h2 class="mb-4">Arsip Pengaduan</h2>

<form method="GET" action="{{ url('admin/arsip') }}" class="row mb-3">

<div class="col-md-4">
<input type="text" name="search" class="form-control"
placeholder="Cari nama atau judul..."
value="{{ request('search') }}">
</div>

<div class="col-md-3">
<select name="status" class="form-control">
<option value="">-- Semua Status --</option>
<option value="selesai" {{ request('status')=='selesai'?'selected':'' }}>Selesai</option>
<option value="diproses" {{ request('status')=='diproses'?'selected':'' }}>Diproses</option>
</select>
</div>

<div class="col-md-2">
<button type="submit" class="btn btn-primary w-100">Filter</button>
</div>

</form>

<table class="table table-bordered table-striped">

<thead class="table-dark text-center">

<tr>
<th>No</th>
<th>Nama</th>
<th>Judul</th>
<th>Isi</th>
<th>Balasan</th>
<th>Status</th>
</tr>

</thead>

<tbody>

@forelse($pengaduan as $index => $item)

<tr>

<td>{{ $pengaduan->firstItem() + $index }}</td>

<td>{{ $item->nama }}</td>

<td>{{ $item->judul }}</td>

<td>{{ \Illuminate\Support\Str::limit($item->isi,50) }}</td>

<td>{{ \Illuminate\Support\Str::limit($item->balasan,50) }}</td>

<td>{{ ucfirst($item->status) }}</td>

</tr>

@empty

<tr>
<td colspan="6" class="text-center">
Tidak ada arsip pengaduan
</td>
</tr>

@endforelse

</tbody>

</table>

<div class="mt-3">

{{ $pengaduan->links() }}

</div>

</div>
@endsection