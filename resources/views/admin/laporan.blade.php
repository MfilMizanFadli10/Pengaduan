@extends('layouts.admin')

@section('content')

<h2>Laporan Sistem</h2>

<div style="display:flex; gap:20px; margin-bottom:20px;">

    <div style="background:#2563eb; color:white; padding:20px; border-radius:10px;">
        <h4>Total Pengaduan</h4>
        <h2>{{ \App\Models\Pengaduan::count() }}</h2>
    </div>

    <div style="background:#16a34a; color:white; padding:20px; border-radius:10px;">
        <h4>Sudah Dibalas</h4>
        <h2>{{ \App\Models\Pengaduan::whereNotNull('balasan')->count() }}</h2>
    </div>

    <div style="background:#dc2626; color:white; padding:20px; border-radius:10px;">
        <h4>Belum Dibalas</h4>
        <h2>{{ \App\Models\Pengaduan::whereNull('balasan')->count() }}</h2>
    </div>

</div>


<div class="row mt-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h5>Grafik Pengaduan Bulanan</h5>
                <canvas id="grafikPengaduan"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5>Persentase Status</h5>
                <canvas id="grafikStatus"></canvas>
            </div>
        </div>
    </div>
</div>

@endsection


@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {

    const ctx1 = document.getElementById('grafikPengaduan');
    if (ctx1) {
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [{
                    label: 'Jumlah Pengaduan',
                    data: [3, 5, 2, 8, 6, 4],
                    borderWidth: 3,
                    fill: true,
                }]
            }
        });
    }

    const ctx2 = document.getElementById('grafikStatus');
    if (ctx2) {
        new Chart(ctx2, {
            type: 'pie',
            data: {
                labels: ['Sudah Dibalas', 'Belum Dibalas'],
                datasets: [{
                    data: [
                        {{ \App\Models\Pengaduan::whereNotNull('balasan')->count() }},
                        {{ \App\Models\Pengaduan::whereNull('balasan')->count() }}
                    ],
                }]
            }
        });
    }

});
</script>
@endpush