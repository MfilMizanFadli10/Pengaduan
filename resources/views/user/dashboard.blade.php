@extends('layouts.app')

@section('content')

<h3 class="mb-4">Dashboard User</h3>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary shadow p-3">
            <h6>Total Pengaduan</h6>
            <h2>{{ $total }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-dark bg-warning shadow p-3">
            <h6>Diproses</h6>
            <h2>{{ $proses }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-white bg-success shadow p-3">
            <h6>Selesai</h6>
            <h2>{{ $selesai }}</h2>
        </div>
    </div>
</div>

<div class="card p-3 shadow">
    <h5 class="mb-3">Pengaduan Terbaru</h5>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Judul</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach(\App\Models\Pengaduan::latest()->take(5)->get() as $key => $p)
            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->judul }}</td>
                <td>
                    <span class="badge bg-primary">
                        {{ $p->status }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection