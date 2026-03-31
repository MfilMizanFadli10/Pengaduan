@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <div class="row mb-3">

        <!-- Total Pengaduan -->
        <div class="col-md-3 mb-2">
            <div class="card text-white bg-primary dashboard-card p-3">
                <h6>Total Pengaduan</h6>
                <h3>{{ $total }}</h3>
            </div>
        </div>

        <!-- Sudah Dibalas -->
        <div class="col-md-3 mb-2">
            <div class="card text-white bg-success dashboard-card p-3">
                <h6>Sudah Dibalas</h6>
                <h3>{{ $sudah }}</h3>
            </div>
        </div>

        <!-- Belum Dibalas -->
        <div class="col-md-3 mb-2">
            <div class="card text-white bg-warning dashboard-card p-3">
                <h6>Belum Dibalas</h6>
                <h3>{{ $belum }}</h3>
            </div>
        </div>

        <!-- Hari Ini -->
        <div class="col-md-3 mb-2">
            <div class="card text-white bg-info dashboard-card p-3">
                <h6>Pengaduan Hari Ini</h6>
                <h3>{{ $hariIni }}</h3>
            </div>
        </div>

    </div>

    <!-- Pengaduan Terbaru -->
    <div class="row">
        <div class="col-12">
            <h5>📌 Pengaduan Terbaru</h5>
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengaduanTerbaru as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->judul }}</td>
                            <td>
                                @if($item->balasan)
                                    <span class="badge bg-success">Sudah Dibalas</span>
                                @else
                                    <span class="badge bg-warning text-dark">Belum Dibalas</span>
                                @endif
                            </td>
                            <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection