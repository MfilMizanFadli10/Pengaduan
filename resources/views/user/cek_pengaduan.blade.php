@extends('layouts.app')

@section('content')

<h3 class="mb-4">Cek Pengaduan</h3>

<div class="card p-4 shadow">

<table class="table table-bordered text-center">

<thead>
<tr>
<th>No</th>
<th>Nama</th>   
<th>Judul</th>
<th>Status</th>
<th>Balasan</th>
</tr>
</thead>

<tbody>

@foreach($data as $key => $item)

<tr>
<td>{{ $key+1 }}</td>
<td>{{ $item->nama }}</td>
<td>{{ $item->judul }}</td>

<td>
@php
$statusClass = 'pending';
if($item->status == 'proses') $statusClass = 'proses';
if($item->status == 'selesai') $statusClass = 'selesai';
@endphp

<span class="badge-status {{ $statusClass }}">
{{ ucfirst($item->status) }}
</span>
</td>

<td>
{{ $item->balasan ?? '-' }}
</td>

</tr>

@endforeach

</tbody>

</table>

</div>

<style>
.badge-status {
padding: 5px 10px;
border-radius: 6px;
font-size: 12px;
color: white;
}

.pending { background: #ffc107; color:black; }
.proses { background: #0dcaf0; }
.selesai { background: #198754; }
</style>

@endsection